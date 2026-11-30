<?php

declare(strict_types=1);

namespace App\Contracts\Services;

use App\DTOs\ResponseTimeData;
use App\Exceptions\ConnectionTimeoutException;

interface ResponseTimeServiceInterface
{
    public function measure(string $domain): ResponseTimeData;
}
