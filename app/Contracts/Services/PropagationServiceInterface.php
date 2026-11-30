<?php

declare(strict_types=1);

namespace App\Contracts\Services;

use App\DTOs\PropagationData;

interface PropagationServiceInterface
{
    public function check(string $domain): PropagationData;
}
