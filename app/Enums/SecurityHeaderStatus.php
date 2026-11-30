<?php

declare(strict_types=1);

namespace App\Enums;

enum SecurityHeaderStatus: string
{
    case Good = 'good';
    case Warning = 'warning';
    case Missing = 'missing';

    public function label(): string
    {
        return match ($this) {
            self::Good => 'Good',
            self::Warning => 'Warning',
            self::Missing => 'Missing',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Good => 'green',
            self::Warning => 'yellow',
            self::Missing => 'red',
        };
    }
}
