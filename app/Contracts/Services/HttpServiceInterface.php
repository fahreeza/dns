<?php

declare(strict_types=1);

namespace App\Contracts\Services;

use App\DTOs\HttpData;

interface HttpServiceInterface
{
    public function check(string $domain): HttpData;
}
