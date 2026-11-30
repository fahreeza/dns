<?php

declare(strict_types=1);

namespace App\Exceptions;

class SslNotFoundException extends DiagnosticException
{
    public function __construct(string $domain)
    {
        parent::__construct(
            message: "SSL certificate not found for {$domain}",
            friendlyMessage: 'Sertifikat SSL tidak ditemukan.',
            errorCode: 'SSL_NOT_FOUND',
        );
    }
}
