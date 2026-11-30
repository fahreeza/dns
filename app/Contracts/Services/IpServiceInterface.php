<?php

declare(strict_types=1);

namespace App\Contracts\Services;

use App\DTOs\IpData;
use App\Exceptions\NxDomainException;

interface IpServiceInterface
{
    public function resolve(string $domain): IpData;
}
