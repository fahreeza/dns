<?php

declare(strict_types=1);

namespace App\Enums;

enum PortStatus: string
{
    case Open = 'open';
    case Closed = 'closed';
    case Filtered = 'filtered';

    public function label(): string
    {
        return match ($this) {
            self::Open => 'Open',
            self::Closed => 'Closed',
            self::Filtered => 'Filtered',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Open => 'green',
            self::Closed => 'red',
            self::Filtered => 'yellow',
        };
    }
}
