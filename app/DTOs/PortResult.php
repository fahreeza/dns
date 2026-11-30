<?php

declare(strict_types=1);

namespace App\DTOs;

use App\Enums\PortStatus;
use JsonSerializable;

final readonly class PortResult implements JsonSerializable
{
    public function __construct(
        public int $port,
        public string $service,
        public PortStatus $status,
    ) {}

    public function jsonSerialize(): array
    {
        return [
            'port' => $this->port,
            'service' => $this->service,
            'status' => $this->status->value,
            'status_label' => $this->status->label(),
            'status_color' => $this->status->color(),
        ];
    }
}
