<?php

declare(strict_types=1);

namespace App\Exceptions;

class DnsLookupException extends DiagnosticException
{
    public function __construct(string $domain, string $reason = '')
    {
        parent::__construct(
            message: "DNS lookup failed for {$domain}: {$reason}",
            friendlyMessage: 'Gagal melakukan DNS lookup.',
            errorCode: 'DNS_ERROR',
        );
    }
}
