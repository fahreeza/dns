<?php

declare(strict_types=1);

namespace App\Enums;

enum DnsRecordType: string
{
    case A = 'A';
    case AAAA = 'AAAA';
    case MX = 'MX';
    case TXT = 'TXT';
    case CNAME = 'CNAME';
    case NS = 'NS';
    case SOA = 'SOA';
}
