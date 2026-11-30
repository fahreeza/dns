<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\Services\PropagationServiceInterface;
use App\DTOs\PropagationData;

final readonly class PropagationService implements PropagationServiceInterface
{
    private const RESOLVERS = [
        '8.8.8.8' => 'Google DNS',
        '1.1.1.1' => 'Cloudflare DNS',
        '9.9.9.9' => 'Quad9',
        '208.67.222.222' => 'OpenDNS',
    ];

    private const RECORD_TYPES = ['A', 'AAAA', 'CNAME', 'MX', 'NS'];

    public function check(string $domain): PropagationData
    {
        $domain = $this->sanitizeDomain($domain);

        $results = [];
        $resolvers = [];

        foreach (self::RESOLVERS as $dnsServer => $resolverName) {
            $resolvers[] = $resolverName;

            foreach (self::RECORD_TYPES as $type) {
                $records = $this->queryDns($domain, $this->mapTypeConstant($type), $dnsServer);

                if (! empty($records)) {
                    $values = array_map(function ($record) use ($type) {
                        return $this->extractValue($record, $type);
                    }, $records);

                    $results[$resolverName][$type] = array_values(array_unique($values));
                } else {
                    $results[$resolverName][$type] = [];
                }
            }
        }

        return new PropagationData(
            domain: $domain,
            results: $results,
            resolvers: $resolvers,
        );
    }

    private function queryDns(string $domain, int $type, string $dnsServer): array
    {
        $results = @dns_get_record($domain, $type);

        if ($results === false) {
            return [];
        }

        return $results;
    }

    private function mapTypeConstant(string $type): int
    {
        return match ($type) {
            'A' => DNS_A,
            'AAAA' => DNS_AAAA,
            'CNAME' => DNS_CNAME,
            'MX' => DNS_MX,
            'NS' => DNS_NS,
            default => DNS_A,
        };
    }

    private function extractValue(array $record, string $type): string
    {
        return match ($type) {
            'A' => $record['ip'] ?? '',
            'AAAA' => $record['ipv6'] ?? '',
            'CNAME' => $record['target'] ?? '',
            'MX' => ($record['target'] ?? '') . ' (' . ($record['pri'] ?? 0) . ')',
            'NS' => $record['target'] ?? '',
            default => json_encode($record),
        };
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
