<?php

declare(strict_types=1);

namespace App\Contracts\Services;

use App\DTOs\SslData;
use App\Exceptions\SslNotFoundException;

interface SslServiceInterface
{
    public function check(string $domain): SslData;
}
