<?php

declare(strict_types=1);

namespace App\DTOs;

use App\Enums\SslStatus;
use JsonSerializable;

final readonly class SslData implements JsonSerializable
{
    public function __construct(
        public string $domain,
        public SslStatus $status,
        public ?string $issuer = null,
        public ?string $commonName = null,
        public array $san = [],
        public ?string $signatureAlgorithm = null,
        public ?string $validFrom = null,
        public ?string $expiredOn = null,
        public ?int $daysRemaining = null,
    ) {}

    public function jsonSerialize(): array
    {
        return [
            'domain' => $this->domain,
            'status' => $this->status->value,
            'status_label' => $this->status->label(),
            'status_color' => $this->status->color(),
            'issuer' => $this->issuer,
            'common_name' => $this->commonName,
            'san' => $this->san,
            'signature_algorithm' => $this->signatureAlgorithm,
            'valid_from' => $this->validFrom,
            'expired_on' => $this->expiredOn,
            'days_remaining' => $this->daysRemaining,
        ];
    }

    public static function empty(string $domain): self
    {
        return new self(domain: $domain, status: SslStatus::Unknown);
    }
}
