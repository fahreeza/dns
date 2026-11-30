<?php

declare(strict_types=1);

namespace App\Contracts\Services;

use App\DTOs\ReverseDnsResult;

interface ReverseDnsServiceInterface
{
    public function resolve(string $ip): ReverseDnsResult;
}
