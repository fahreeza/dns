<?php

declare(strict_types=1);

namespace App\Enums;

enum SslStatus: string
{
    case Valid = 'valid';
    case Expired = 'expired';
    case SelfSigned = 'self_signed';
    case Unknown = 'unknown';

    public function label(): string
    {
        return match ($this) {
            self::Valid => 'Valid',
            self::Expired => 'Expired',
            self::SelfSigned => 'Self Signed',
            self::Unknown => 'Unknown',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Valid => 'green',
            self::Expired => 'red',
            self::SelfSigned => 'yellow',
            self::Unknown => 'gray',
        };
    }
}
