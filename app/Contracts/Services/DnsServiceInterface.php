<?php

declare(strict_types=1);

namespace App\Contracts\Services;

use App\DTOs\DnsRecordsCollection;
use App\Exceptions\DnsLookupException;

interface DnsServiceInterface
{
    public function resolve(string $domain): DnsRecordsCollection;
}
