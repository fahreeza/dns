<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;

class Setting extends Model
{
    protected $fillable = [
        'key',
        'value',
        'cast',
        'group',
        'label',
        'description',
        'is_encrypted',
    ];

    protected function casts(): array
    {
        return [
            'is_encrypted' => 'boolean',
        ];
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        $setting = static::where('key', $key)->first();

        if (! $setting) {
            return $default;
        }

        $value = $setting->is_encrypted
            ? Crypt::decryptString($setting->value)
            : $setting->value;

        return match ($setting->cast) {
            'integer' => (int) $value,
            'boolean' => (bool) $value,
            'json' => json_decode($value, true),
            default => $value,
        };
    }

    public static function set(string $key, mixed $value, ?string $cast = null, ?bool $isEncrypted = null): self
    {
        $setting = static::firstOrNew(['key' => $key]);

        if ($cast !== null) {
            $setting->cast = $cast;
        }

        if ($isEncrypted !== null) {
            $setting->is_encrypted = $isEncrypted;
        }

        if ($setting->is_encrypted) {
            $setting->value = Crypt::encryptString((string) $value);
        } else {
            $setting->value = match (gettype($value)) {
                'array' => json_encode($value),
                default => (string) $value,
            };
        }

        $setting->save();

        return $setting;
    }
}
