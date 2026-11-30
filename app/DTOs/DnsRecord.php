<?php

declare(strict_types=1);

namespace App\DTOs;

use JsonSerializable;

final readonly class DnsRecord implements JsonSerializable
{
    public function __construct(
        public string $type,
        public string $host,
        public string $value,
        public ?int $ttl = null,
        public ?int $priority = null,
        public ?string $tag = null,
    ) {}

    public function jsonSerialize(): array
    {
        return array_filter([
            'type' => $this->type,
            'host' => $this->host,
            'value' => $this->value,
            'ttl' => $this->ttl,
            'priority' => $this->priority,
            'tag' => $this->tag,
        ], fn($v) => $v !== null);
    }
}
