<?php

declare(strict_types=1);

namespace App\DTOs;

use JsonSerializable;

final readonly class ReverseDnsResult implements JsonSerializable
{
    /** @param string[] $hostnames */
    public function __construct(
        public string $ip,
        public array $hostnames = [],
        /** @param array<string, string> $forwardResults hostname => ip */
        public array $forwardResults = [],
        public string $validationStatus = 'no_record',
    ) {}

    public function jsonSerialize(): array
    {
        return [
            'ip' => $this->ip,
            'hostnames' => $this->hostnames,
            'forward_results' => $this->forwardResults,
            'validation_status' => $this->validationStatus,
        ];
    }

    public static function empty(string $ip): self
    {
        return new self(ip: $ip, validationStatus: 'no_record');
    }
}
