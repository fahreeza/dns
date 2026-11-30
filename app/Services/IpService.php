<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\Services\IpServiceInterface;
use App\Contracts\Services\ReverseDnsServiceInterface;
use App\DTOs\IpData;
use App\Exceptions\NxDomainException;
use Illuminate\Support\Facades\Http;

final readonly class IpService implements IpServiceInterface
{
    public function __construct(
        private ReverseDnsServiceInterface $reverseDns,
    ) {}

    public function resolve(string $domain): IpData
    {
        $domain = $this->sanitizeDomain($domain);

        $ipv4 = gethostbyname($domain);
        if ($ipv4 === $domain) {
            $ipv4 = null;
        }

        $ipv6 = null;
        $records = @dns_get_record($domain, DNS_AAAA);
        if (! empty($records)) {
            $ipv6 = $records[0]['ipv6'] ?? null;
        }

        if ($ipv4 === null && $ipv6 === null) {
            throw new NxDomainException($domain);
        }

        $reverseDnsIpv4 = null;
        $reverseDnsIpv6 = null;

        if ($ipv4 !== null) {
            $result = $this->reverseDns->resolve($ipv4);
            $reverseDnsIpv4 = $result->jsonSerialize();
        }

        if ($ipv6 !== null) {
            $result = $this->reverseDns->resolve($ipv6);
            $reverseDnsIpv6 = $result->jsonSerialize();
        }

        $geo = $this->lookupGeo($ipv4 ?? $ipv6);

        return new IpData(
            domain: $domain,
            ipv4: $ipv4,
            ipv6: $ipv6,
            reverseDnsIpv4: $reverseDnsIpv4,
            reverseDnsIpv6: $reverseDnsIpv6,
            asn: $geo['asn'] ?? null,
            isp: $geo['isp'] ?? null,
            organization: $geo['org'] ?? null,
            country: $geo['country'] ?? null,
            region: $geo['region'] ?? null,
            city: $geo['city'] ?? null,
        );
    }

    private function lookupGeo(?string $ip): array
    {
        if ($ip === null) {
            return [];
        }

        try {
            $response = Http::timeout(5)
                ->get("http://ip-api.com/json/{$ip}", [
                    'fields' => 'country,regionName,city,isp,org,as',
                ]);

            if ($response->successful()) {
                $data = $response->json();

                return [
                    'country' => $data['country'] ?? null,
                    'region' => $data['regionName'] ?? null,
                    'city' => $data['city'] ?? null,
                    'isp' => $data['isp'] ?? null,
                    'org' => $data['org'] ?? null,
                    'asn' => $data['as'] ?? null,
                ];
            }
        } catch (\Exception $e) {
        }

        return [];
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
