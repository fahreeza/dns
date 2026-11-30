<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\Services\SslServiceInterface;
use App\DTOs\SslData;
use App\Enums\SslStatus;
use App\Exceptions\SslNotFoundException;

final readonly class SslService implements SslServiceInterface
{
    public function check(string $domain): SslData
    {
        $domain = $this->sanitizeDomain($domain);

        $context = stream_context_create([
            'ssl' => [
                'capture_peer_cert' => true,
                'verify_peer' => false,
                'verify_peer_name' => false,
            ],
        ]);

        $errno = 0;
        $errstr = '';

        $socket = @stream_socket_client(
            "ssl://{$domain}:443",
            $errno,
            $errstr,
            10,
            STREAM_CLIENT_CONNECT,
            $context
        );

        if (! $socket) {
            throw new SslNotFoundException($domain);
        }

        $params = stream_context_get_params($socket);
        $cert = $params['options']['ssl']['peer_certificate'] ?? null;

        fclose($socket);

        if (! $cert) {
            throw new SslNotFoundException($domain);
        }

        $parsed = openssl_x509_parse($cert);

        if (! $parsed) {
            return SslData::empty($domain);
        }

        $issuer = $parsed['issuer']['CN'] ?? ($parsed['issuer']['O'] ?? null);
        $commonName = $parsed['subject']['CN'] ?? null;
        $san = [];
        if (! empty($parsed['extensions']['subjectAltName'])) {
            $sanParts = explode(', ', $parsed['extensions']['subjectAltName']);
            foreach ($sanParts as $part) {
                $clean = trim(str_replace(['DNS:', 'IP Address:'], '', $part));
                if ($clean) {
                    $san[] = $clean;
                }
            }
        }

        $validFrom = date('Y-m-d H:i:s', $parsed['validFrom_time_t'] ?? 0);
        $validTo = date('Y-m-d H:i:s', $parsed['validTo_time_t'] ?? 0);
        $now = time();
        $expireTime = $parsed['validTo_time_t'] ?? 0;
        $daysRemaining = $expireTime > 0 ? (int) ceil(($expireTime - $now) / 86400) : null;

        $isSelfSigned = ($parsed['issuer']['CN'] ?? '') === ($parsed['subject']['CN'] ?? '');

        $status = SslStatus::Valid;
        if ($daysRemaining !== null && $daysRemaining < 0) {
            $status = SslStatus::Expired;
        } elseif ($isSelfSigned) {
            $status = SslStatus::SelfSigned;
        }

        return new SslData(
            domain: $domain,
            status: $status,
            issuer: $issuer ? (string) $issuer : null,
            commonName: $commonName ? (string) $commonName : null,
            san: $san,
            signatureAlgorithm: $parsed['signatureTypeSN'] ?? null,
            validFrom: $validFrom,
            expiredOn: $validTo,
            daysRemaining: $daysRemaining,
        );
    }

    private function sanitizeDomain(string $domain): string
    {
        $domain = strtolower(trim($domain));
        $domain = preg_replace('#^https?://#', '', $domain);
        $domain = rtrim($domain, '/');
        $domain = strtok($domain, '/');

        return $domain;
    }
}
