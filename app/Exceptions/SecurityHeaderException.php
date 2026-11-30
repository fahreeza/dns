<?php

declare(strict_types=1);

namespace App\Exceptions;

class SecurityHeaderException extends DiagnosticException
{
    public function __construct(string $domain, string $reason = '')
    {
        parent::__construct(
            message: "Security header check failed for {$domain}: {$reason}",
            friendlyMessage: 'Gagal melakukan pengecekan security header.',
            errorCode: 'SECURITY_HEADER_ERROR',
        );
    }
}
