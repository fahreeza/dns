<?php

declare(strict_types=1);

namespace App\Contracts\Services;

use App\DTOs\WhoisData;
use App\Exceptions\WhoisLookupException;

interface WhoisServiceInterface
{
    public function lookup(string $domain): WhoisData;
}
