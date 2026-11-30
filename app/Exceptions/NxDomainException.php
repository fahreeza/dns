<?php

declare(strict_types=1);

namespace App\Exceptions;

class NxDomainException extends DiagnosticException
{
    public function __construct(string $domain)
    {
        parent::__construct(
            message: "NXDOMAIN: {$domain} does not exist",
            friendlyMessage: 'Domain tidak ditemukan. Periksa kembali penulisan domain.',
            errorCode: 'NXDOMAIN',
        );
    }
}
