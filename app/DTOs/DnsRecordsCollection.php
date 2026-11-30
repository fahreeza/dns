<?php

declare(strict_types=1);

namespace App\DTOs;

use JsonSerializable;

final readonly class DnsRecordsCollection implements JsonSerializable
{
    /** @param DnsRecord[] $records */
    public function __construct(
        public string $domain,
        public array $records = [],
    ) {}

    public function jsonSerialize(): array
    {
        return [
            'domain' => $this->domain,
            'records' => array_map(fn(DnsRecord $r) => $r->jsonSerialize(), $this->records),
        ];
    }

    public static function empty(string $domain): self
    {
        return new self(domain: $domain);
    }
}
