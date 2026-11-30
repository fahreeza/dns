<?php

declare(strict_types=1);

namespace App\DTOs;

use JsonSerializable;

final readonly class PortScanData implements JsonSerializable
{
    /** @param PortResult[] $ports */
    public function __construct(
        public string $host,
        public string $ip,
        public string $profile = 'common',
        public array $ports = [],
    ) {}

    public function jsonSerialize(): array
    {
        return [
            'host' => $this->host,
            'ip' => $this->ip,
            'profile' => $this->profile,
            'ports' => array_map(fn(PortResult $p) => $p->jsonSerialize(), $this->ports),
        ];
    }
}
