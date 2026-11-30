<?php

declare(strict_types=1);

namespace App\Exceptions;

class ConnectionTimeoutException extends DiagnosticException
{
    public function __construct(string $target, int $timeout = 10)
    {
        parent::__construct(
            message: "Connection timed out to {$target} after {$timeout}s",
            friendlyMessage: 'Koneksi timeout. Server tidak merespon.',
            errorCode: 'CONNECTION_TIMEOUT',
        );
    }
}
