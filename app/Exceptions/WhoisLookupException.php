<?php

declare(strict_types=1);

namespace App\Exceptions;

class WhoisLookupException extends DiagnosticException
{
    public function __construct(string $domain, string $reason = '')
    {
        parent::__construct(
            message: "WHOIS lookup failed for {$domain}: {$reason}",
            friendlyMessage: 'Gagal melakukan WHOIS lookup.',
            errorCode: 'WHOIS_ERROR',
        );
    }
}
