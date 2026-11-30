<?php

declare(strict_types=1);

namespace App\DTOs;

use JsonSerializable;

final readonly class ResponseTimeData implements JsonSerializable
{
    public function __construct(
        public string $domain,
        public float $min = 0,
        public float $max = 0,
        public float $average = 0,
        /** @param float[] $samples */
        public array $samples = [],
    ) {}

    public function jsonSerialize(): array
    {
        return [
            'domain' => $this->domain,
            'min' => round($this->min, 2),
            'max' => round($this->max, 2),
            'average' => round($this->average, 2),
            'samples' => array_map(fn(float $s) => round($s, 2), $this->samples),
        ];
    }

    public static function empty(string $domain): self
    {
        return new self(domain: $domain);
    }
}
