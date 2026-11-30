<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SearchHistory extends Model
{
    protected $fillable = [
        'domain',
        'resolved_ip',
        'ssl_status',
        'http_status',
        'checked_at',
        'user_ip',
        'user_agent',
    ];

    protected function casts(): array
    {
        return [
            'checked_at' => 'datetime',
            'http_status' => 'integer',
        ];
    }
}
