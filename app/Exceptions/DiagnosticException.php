<?php

declare(strict_types=1);

namespace App\Exceptions;

use Exception;

class DiagnosticException extends Exception
{
    public function __construct(
        string $message = '',
        int $code = 0,
        ?\Throwable $previous = null,
        public readonly string $friendlyMessage = '',
        public readonly string $errorCode = '',
    ) {
        parent::__construct($message, $code, $previous);
    }
}
