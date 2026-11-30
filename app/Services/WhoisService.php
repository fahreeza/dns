<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\Services\WhoisServiceInterface;
use App\DTOs\WhoisData;
use App\Exceptions\WhoisLookupException;

final readonly class WhoisService implements WhoisServiceInterface
{
    private const IANA_SERVER = 'whois.iana.org';
    private const IANA_PORT = 43;
    private const TIMEOUT = 10;

    /** Multi-part TLDs where the public suffix has 2 parts beyond the main label. */
    private const MULTI_PART_TLDS = [
        'my.id', 'co.id', 'or.id', 'ac.id', 'sch.id', 'go.id', 'net.id', 'web.id',
        'co.uk', 'org.uk', 'ac.uk', 'gov.uk', 'net.uk', 'sch.uk', 'me.uk',
        'com.au', 'net.au', 'org.au', 'gov.au', 'edu.au',
        'co.nz', 'net.nz', 'org.nz', 'govt.nz',
        'co.jp', 'or.jp', 'ne.jp', 'ac.jp', 'go.jp',
        'com.br', 'net.br', 'org.br', 'gov.br', 'edu.br',
        'co.za', 'web.za', 'org.za', 'net.za', 'gov.za',
        'co.in', 'net.in', 'org.in', 'firm.in', 'gen.in', 'ind.in',
        'com.tw', 'net.tw', 'org.tw', 'gov.tw',
        'com.cn', 'net.cn', 'org.cn', 'gov.cn',
        'com.pl', 'net.pl', 'org.pl', 'gov.pl',
    ];

    public function lookup(string $domain): WhoisData
    {
        $domain = $this->sanitizeDomain($domain);
        $registrableDomain = $this->extractRegistrableDomain($domain);

        $result = null;
        $domainsToTry = array_unique([$domain, $registrableDomain]);

        foreach ($domainsToTry as $tryDomain) {
            if ($tryDomain === $domain && $domain !== $registrableDomain) {
                continue;
            }

            try {
                $result = $this->doLookup($tryDomain);
                if ($result->registrar !== null || ! empty($result->nameServers) || $result->createdDate !== null) {
                    return $result;
                }
            } catch (\Throwable $e) {
                continue;
            }
        }

        return $result ?? WhoisData::empty($domain);
    }

    private function doLookup(string $domain): WhoisData
    {
        try {
            $referral = $this->queryWhois(self::IANA_SERVER, $domain);

            $whoisServer = $this->extractWhoisServer($referral);
            if ($whoisServer === null) {
                return $this->parseWhoisResponse($domain, $referral);
            }

            $response = $this->queryWhois($whoisServer, $domain);
            return $this->parseWhoisResponse($domain, $response);

        } catch (\Throwable $e) {
            throw new WhoisLookupException($domain, $e->getMessage());
        }
    }

    private function extractRegistrableDomain(string $domain): string
    {
        $parts = explode('.', $domain);

        if (count($parts) < 2) {
            return $domain;
        }

        $foundMatch = false;
        foreach (self::MULTI_PART_TLDS as $multiTld) {
            $tldParts = explode('.', $multiTld);
            $domainEnd = array_slice($parts, -count($tldParts));

            if ($domainEnd === $tldParts) {
                $foundMatch = true;
                break;
            }

            // Quick heuristic: check last 2 parts match any multi-part TLD
            $lastTwo = array_slice($parts, -2);
            $expectedLastTwo = array_slice($tldParts, -2);
            if ($lastTwo === $expectedLastTwo) {
                $foundMatch = true;
                break;
            }
        }

        // For multi-part TLDs: keep last 3 parts (domain.tld.suffix)
        // For single TLDs: keep last 2 parts (domain.tld)
        $labelCount = $foundMatch ? 3 : 2;

        if (count($parts) <= $labelCount) {
            return $domain;
        }

        return implode('.', array_slice($parts, -$labelCount));
    }

    private function queryWhois(string $server, string $domain): string
    {
        $fp = @fsockopen($server, self::IANA_PORT, $errno, $errstr, self::TIMEOUT);

        if (! $fp) {
            throw new \RuntimeException("Failed to connect to {$server}: {$errstr}");
        }

        stream_set_timeout($fp, self::TIMEOUT);

        fwrite($fp, $domain . "\r\n");

        $response = '';
        while (! feof($fp)) {
            $response .= fread($fp, 8192);
        }

        fclose($fp);

        return $response;
    }

    private function extractWhoisServer(string $response): ?string
    {
        $patterns = [
            '/whois:\s*([^\s]+)/i',
            '/WHOIS Server:\s*([^\s]+)/i',
            '/Registrar WHOIS Server:\s*([^\s]+)/i',
            '/whois\s+([^\s]+)/i',
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $response, $matches)) {
                return trim($matches[1]);
            }
        }

        return null;
    }

    private function parseWhoisResponse(string $domain, string $response): WhoisData
    {
        $response = mb_convert_encoding($response, 'UTF-8', 'auto');

        return new WhoisData(
            domain: $domain,
            registrar: $this->extractField($response, ['Registrar:', 'Sponsoring Registrar:']),
            createdDate: $this->extractDate($response, ['Creation Date:', 'Created:', 'Created on:', 'created:']),
            updatedDate: $this->extractDate($response, ['Updated Date:', 'Modified:', 'Last Updated:', 'changed:']),
            expirationDate: $this->extractDate($response, [
                'Registry Expiry Date:', 'Expiry Date:', 'Expiration Date:',
                'Expires on:', 'paid-till:', 'Registrar Registration Expiration Date:',
            ]),
            status: $this->extractStatuses($response),
            nameServers: $this->extractNameServers($response),
            dnssec: $this->extractDnssec($response),
            registrantCountry: $this->extractField($response, ['Registrant Country:', 'Country:']),
        );
    }

    private function extractField(string $response, array $keys): ?string
    {
        foreach ($keys as $key) {
            if (preg_match('/' . preg_quote($key, '/') . '\s*(.+)/i', $response, $matches)) {
                $value = trim($matches[1]);
                return $value !== '' && $value !== 'REDACTED FOR PRIVACY' ? $value : null;
            }
        }

        return null;
    }

    private function extractDate(string $response, array $keys): ?string
    {
        foreach ($keys as $key) {
            if (preg_match('/' . preg_quote($key, '/') . '\s*(.+)/i', $response, $matches)) {
                $dateStr = trim($matches[1]);
                $timestamp = strtotime($dateStr);
                return $timestamp ? date('Y-m-d H:i:s', $timestamp) : $dateStr;
            }
        }

        return null;
    }

    private function extractStatuses(string $response): array
    {
        $statuses = [];
        if (preg_match_all('/\bDomain Status:\s*(.+)/i', $response, $matches)) {
            foreach ($matches[1] as $status) {
                $clean = trim(preg_replace('/\s*https?:\/\/.*$/i', '', $status));
                $statuses[] = $clean;
            }
        }

        return array_values(array_unique($statuses));
    }

    private function extractNameServers(string $response): array
    {
        $servers = [];
        if (preg_match_all('/\bName Server:\s*([^\s]+)/i', $response, $matches)) {
            foreach ($matches[1] as $ns) {
                $clean = strtolower(trim($ns));
                if ($clean) {
                    $servers[] = $clean;
                }
            }
        }

        if (empty($servers)) {
            if (preg_match_all('/\bnserver:\s*([^\s]+)/i', $response, $matches)) {
                foreach ($matches[1] as $ns) {
                    $clean = strtolower(trim($ns));
                    if ($clean) {
                        $servers[] = $clean;
                    }
                }
            }
        }

        return array_values(array_unique($servers));
    }

    private function extractDnssec(string $response): ?bool
    {
        if (preg_match('/DNSSEC:\s*(.+)/i', $response, $matches)) {
            $value = strtolower(trim($matches[1]));
            return match (true) {
                str_contains($value, 'signed') => true,
                str_contains($value, 'unsigned') => false,
                default => null,
            };
        }

        return null;
    }

    private function sanitizeDomain(string $domain): string
    {
        $domain = strtolower(trim($domain));
        $domain = preg_replace('#^https?://#', '', $domain);
        $domain = rtrim($domain, '/');
        $domain = strtok($domain, '/');

        return $domain;
    }
}
