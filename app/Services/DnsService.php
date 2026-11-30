<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\Services\DnsServiceInterface;
use App\DTOs\DnsRecord;
use App\DTOs\DnsRecordsCollection;
use App\Exceptions\DnsLookupException;

final readonly class DnsService implements DnsServiceInterface
{
    public function resolve(string $domain): DnsRecordsCollection
    {
        $domain = $this->sanitizeDomain($domain);

        $records = [];
        $types = [DNS_A, DNS_AAAA, DNS_MX, DNS_TXT, DNS_CNAME, DNS_NS, DNS_SOA];

        foreach ($types as $type) {
            $results = @dns_get_record($domain, $type);

            if ($results === false || empty($results)) {
                continue;
            }

            foreach ($results as $result) {
                $records[] = $this->parseRecord($result);
            }
        }

        if (empty($records)) {
            $check = @dns_get_record($domain, DNS_A);
            if ($check === false) {
                throw new DnsLookupException($domain, 'DNS query failed');
            }
        }

        return new DnsRecordsCollection(domain: $domain, records: $records);
    }

    private function parseRecord(array $result): DnsRecord
    {
        $type = strtoupper($result['type'] ?? 'UNKNOWN');
        $host = $result['host'] ?? '';
        $value = '';
        $ttl = $result['ttl'] ?? null;
        $priority = $result['pri'] ?? null;

        switch ($type) {
            case 'A':
            case 'AAAA':
                $value = $result['ip'] ?? ($result['ipv6'] ?? '');
                break;
            case 'CNAME':
                $value = $result['target'] ?? '';
                break;
            case 'MX':
                $value = $result['target'] ?? '';
                break;
            case 'NS':
                $value = $result['target'] ?? '';
                break;
            case 'TXT':
                $txt = $result['txt'] ?? '';
                $value = $txt;
                break;
            case 'SOA':
                $mname = $result['mname'] ?? '';
                $rname = $result['rname'] ?? '';
                $value = "{$mname} {$rname}";
                break;
            default:
                $value = json_encode($result);
        }

        return new DnsRecord(
            type: $type,
            host: $host,
            value: $value,
            ttl: $ttl,
            priority: $priority,
            tag: $type === 'TXT' ? $this->detectTxtTag($value) : null,
        );
    }

    private function detectTxtTag(string $value): ?string
    {
        $lower = strtolower($value);

        if (str_starts_with($lower, 'v=spf1') || str_contains($lower, 'spf2.0')) {
            return 'spf';
        }
        if (str_contains($lower, 'dkim') || str_starts_with($lower, 'k=rsa') || str_contains($lower, 'p=')) {
            return 'dkim';
        }
        if (str_starts_with($lower, 'v=dmarc1')) {
            return 'dmarc';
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
