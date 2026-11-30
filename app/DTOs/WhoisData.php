<?php

declare(strict_types=1);

namespace App\DTOs;

use JsonSerializable;

final readonly class WhoisData implements JsonSerializable
{
    public function __construct(
        public string $domain,
        public ?string $registrar = null,
        public ?string $createdDate = null,
        public ?string $updatedDate = null,
        public ?string $expirationDate = null,
        public array $status = [],
        public array $nameServers = [],
        public ?bool $dnssec = null,
        public ?string $registrantCountry = null,
    ) {}

    public function jsonSerialize(): array
    {
        return [
            'domain' => $this->domain,
            'registrar' => $this->registrar,
            'created_date' => $this->createdDate,
            'updated_date' => $this->updatedDate,
            'expiration_date' => $this->expirationDate,
            'status' => $this->status,
            'name_servers' => $this->nameServers,
            'dnssec' => $this->dnssec,
            'registrant_country' => $this->registrantCountry,
        ];
    }

    public static function empty(string $domain): self
    {
        return new self(domain: $domain);
    }
}
