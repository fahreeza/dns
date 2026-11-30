<?php

declare(strict_types=1);

namespace App\DTOs;

use JsonSerializable;

final readonly class IpData implements JsonSerializable
{
    /** @param array<string, mixed>|null $reverseDns */
    public function __construct(
        public string $domain,
        public ?string $ipv4 = null,
        public ?string $ipv6 = null,
        public ?array $reverseDnsIpv4 = null,
        public ?array $reverseDnsIpv6 = null,
        public ?string $asn = null,
        public ?string $isp = null,
        public ?string $organization = null,
        public ?string $country = null,
        public ?string $region = null,
        public ?string $city = null,
    ) {}

    public function jsonSerialize(): array
    {
        return [
            'domain' => $this->domain,
            'ipv4' => $this->ipv4,
            'ipv6' => $this->ipv6,
            'reverse_dns_ipv4' => $this->reverseDnsIpv4,
            'reverse_dns_ipv6' => $this->reverseDnsIpv6,
            'asn' => $this->asn,
            'isp' => $this->isp,
            'organization' => $this->organization,
            'country' => $this->country,
            'region' => $this->region,
            'city' => $this->city,
        ];
    }

    public static function empty(string $domain): self
    {
        return new self(domain: $domain);
    }
}
