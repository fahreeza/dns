<?php

declare(strict_types=1);

namespace App\DTOs;

use JsonSerializable;

final readonly class PropagationData implements JsonSerializable
{
    public function __construct(
        public string $domain,
        /** @param array<string, array<string, string|null>> $results  resolver -> record_type -> value */
        public array $results = [],
        public array $resolvers = [],
    ) {}

    public function jsonSerialize(): array
    {
        return [
            'domain' => $this->domain,
            'results' => $this->results,
            'resolvers' => $this->resolvers,
        ];
    }

    public static function empty(string $domain): self
    {
        return new self(
            domain: $domain,
            resolvers: ['Google DNS', 'Cloudflare DNS', 'Quad9', 'OpenDNS'],
        );
    }
}
