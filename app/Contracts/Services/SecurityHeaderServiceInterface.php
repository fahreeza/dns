<?php

declare(strict_types=1);

namespace App\Contracts\Services;

use App\DTOs\SecurityHeaderData;

interface SecurityHeaderServiceInterface
{
    public function check(string $domain): SecurityHeaderData;
}
