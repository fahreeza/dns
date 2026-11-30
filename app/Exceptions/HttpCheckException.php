<?php

declare(strict_types=1);

namespace App\Exceptions;

class HttpCheckException extends DiagnosticException
{
    public function __construct(string $domain, string $reason = '')
    {
        parent::__construct(
            message: "HTTP check failed for {$domain}: {$reason}",
            friendlyMessage: 'Gagal melakukan HTTP check.',
            errorCode: 'HTTP_ERROR',
        );
    }
}
