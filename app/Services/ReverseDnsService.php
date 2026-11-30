<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\Services\ReverseDnsServiceInterface;
use App\DTOs\ReverseDnsResult;
use Illuminate\Support\Facades\Http;

final readonly class ReverseDnsService implements ReverseDnsServiceInterface
{
    public function resolve(string $ip): ReverseDnsResult
    {
        $ip = trim($ip);

        if (empty($ip) || ! $this->isValidIp($ip)) {
            return ReverseDnsResult::empty($ip);
        }

        $hostnames = $this->resolvePtr($ip);
        $forwardResults = [];
        $allMatch = true;
        $anyHostname = false;

        foreach ($hostnames as $hostname) {
            $forwardIp = $this->resolveForward($hostname);
            if ($forwardIp !== null) {
                $anyHostname = true;
                $forwardResults[$hostname] = $forwardIp;
                if ($forwardIp !== $ip) {
                    $allMatch = false;
                }
            }
        }

        $validationStatus = match (true) {
            empty($hostnames) => 'no_record',
            ! $anyHostname => 'no_record',
            $allMatch => 'confirmed',
            default => 'mismatch',
        };

        return new ReverseDnsResult(
            ip: $ip,
            hostnames: $hostnames,
            forwardResults: $forwardResults,
            validationStatus: $validationStatus,
        );
    }

    private function resolvePtr(string $ip): array
    {
        // Primary: gethostbyaddr()
        $hostname = @gethostbyaddr($ip);

        if ($hostname !== false && $hostname !== $ip) {
            return [$hostname];
        }

        // Fallback: DNS over HTTPS via Cloudflare
        $arpa = $this->toArpa($ip);
        if ($arpa === null) {
            return [];
        }

        try {
            $response = Http::withHeaders(['Accept' => 'application/dns-json'])
                ->timeout(5)
                ->get('https://cloudflare-dns.com/dns-query', [
                    'name' => $arpa,
                    'type' => 'PTR',
                ]);

            if ($response->successful()) {
                $data = $response->json();
                $hostnames = [];

                foreach ($data['Answer'] ?? [] as $answer) {
                    if (($answer['type'] ?? 0) === 12) {
                        $name = rtrim($answer['data'] ?? '', '.');
                        if ($name && ! in_array($name, $hostnames, true)) {
                            $hostnames[] = $name;
                        }
                    }
                }

                return $hostnames;
            }
        } catch (\Exception $e) {
        }

        // Secondary fallback: Google DNS over HTTPS
        try {
            $response = Http::withHeaders(['Accept' => 'application/dns-json'])
                ->timeout(5)
                ->get('https://dns.google/resolve', [
                    'name' => $arpa,
                    'type' => 'PTR',
                ]);

            if ($response->successful()) {
                $data = $response->json();
                $hostnames = [];

                foreach ($data['Answer'] ?? [] as $answer) {
                    if (($answer['type'] ?? 0) === 12) {
                        $name = rtrim($answer['data'] ?? '', '.');
                        if ($name && ! in_array($name, $hostnames, true)) {
                            $hostnames[] = $name;
                        }
                    }
                }

                return $hostnames;
            }
        } catch (\Exception $e) {
        }

        return [];
    }

    private function resolveForward(string $hostname): ?string
    {
        $ip = @gethostbyname($hostname);

        if ($ip !== false && $ip !== $hostname && $this->isValidIp($ip)) {
            return $ip;
        }

        try {
            $response = Http::withHeaders(['Accept' => 'application/dns-json'])
                ->timeout(5)
                ->get('https://cloudflare-dns.com/dns-query', [
                    'name' => $hostname,
                    'type' => 'A',
                ]);

            if ($response->successful()) {
                $data = $response->json();
                foreach ($data['Answer'] ?? [] as $answer) {
                    if (($answer['type'] ?? 0) === 1) {
                        return $answer['data'] ?? null;
                    }
                }
            }
        } catch (\Exception $e) {
        }

        return null;
    }

    private function toArpa(string $ip): ?string
    {
        if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
            $parts = array_reverse(explode('.', $ip));
            return implode('.', $parts) . '.in-addr.arpa';
        }

        if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6)) {
            $hex = implode('', array_map(
                fn(string $g) => str_pad($g, 4, '0', STR_PAD_LEFT),
                explode(':', $this->expandIpv6($ip))
            ));
            return implode('.', array_reverse(str_split($hex))) . '.ip6.arpa';
        }

        return null;
    }

    private function expandIpv6(string $ip): string
    {
        if (str_contains($ip, '::')) {
            $parts = explode('::', $ip);
            $left = $parts[0] !== '' ? explode(':', $parts[0]) : [];
            $right = isset($parts[1]) && $parts[1] !== '' ? explode(':', $parts[1]) : [];
            $missing = 8 - count($left) - count($right);
            return implode(':', array_merge($left, array_fill(0, $missing, '0'), $right));
        }
        return $ip;
    }

    private function isValidIp(string $ip): bool
    {
        return filter_var($ip, FILTER_VALIDATE_IP) !== false;
    }
}
