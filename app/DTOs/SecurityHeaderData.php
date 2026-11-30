<?php

declare(strict_types=1);

namespace App\DTOs;

use App\Enums\SecurityHeaderStatus;
use JsonSerializable;

final readonly class SecurityHeaderData implements JsonSerializable
{
    /** @param SecurityHeaderItem[] $items */
    public function __construct(
        public string $domain,
        public array $items = [],
    ) {}

    public function jsonSerialize(): array
    {
        return [
            'domain' => $this->domain,
            'items' => array_map(fn (SecurityHeaderItem $i) => $i->jsonSerialize(), $this->items),
            'summary' => [
                'good' => $this->count(SecurityHeaderStatus::Good),
                'warning' => $this->count(SecurityHeaderStatus::Warning),
                'missing' => $this->count(SecurityHeaderStatus::Missing),
            ],
        ];
    }

    public static function empty(string $domain): self
    {
        return new self(domain: $domain);
    }

    private function count(SecurityHeaderStatus $status): int
    {
        return count(array_filter(
            $this->items,
            fn (SecurityHeaderItem $item) => $item->status === $status,
        ));
    }
}
