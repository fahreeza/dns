<?php

declare(strict_types=1);

namespace App\Exceptions;

class InvalidDomainException extends DiagnosticException
{
    public function __construct(string $domain)
    {
        parent::__construct(
            message: "Invalid domain: {$domain}",
            friendlyMessage: 'Domain tidak valid. Periksa kembali penulisan domain.',
            errorCode: 'INVALID_DOMAIN',
        );
    }
}
