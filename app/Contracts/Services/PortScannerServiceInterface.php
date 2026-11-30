<?php

declare(strict_types=1);

namespace App\Contracts\Services;

use App\DTOs\PortScanData;

interface PortScannerServiceInterface
{
    /**
     * @param int[] $customPorts
     */
    public function scan(string $target, string $profile = 'common', array $customPorts = []): PortScanData;
}
