<?php

declare(strict_types=1);

namespace App\DTOs;

use App\Enums\SecurityHeaderStatus;
use JsonSerializable;

final readonly class SecurityHeaderItem implements JsonSerializable
{
    public function __construct(
        public string $name,
        public string $header,
        public SecurityHeaderStatus $status,
        public ?string $value = null,
    ) {}

    public function jsonSerialize(): array
    {
        return [
            'name' => $this->name,
            'header' => $this->header,
            'status' => $this->status->value,
            'status_label' => $this->status->label(),
            'status_color' => $this->status->color(),
            'value' => $this->value,
        ];
    }
}
