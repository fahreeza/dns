<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\Services\SecurityHeaderServiceInterface;
use App\DTOs\SecurityHeaderData;
use App\DTOs\SecurityHeaderItem;
use App\Enums\SecurityHeaderStatus;
use App\Exceptions\ConnectionTimeoutException;
use App\Exceptions\SecurityHeaderException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

final readonly class SecurityHeaderService implements SecurityHeaderServiceInterface
{
    private const TIMEOUT = 10;

    private const CONNECT_TIMEOUT = 5;

    /** @var array<int, array{name: string, header: string}> */
    private const HEADERS = [
        ['name' => 'Content Security Policy', 'header' => 'Content-Security-Policy'],
        ['name' => 'Strict Transport Security', 'header' => 'Strict-Transport-Security'],
        ['name' => 'X-Frame-Options', 'header' => 'X-Frame-Options'],
        ['name' => 'X-Content-Type-Options', 'header' => 'X-Content-Type-Options'],
        ['name' => 'Referrer Policy', 'header' => 'Referrer-Policy'],
        ['name' => 'Permissions Policy', 'header' => 'Permissions-Policy'],
        ['name' => 'Cross-Origin-Opener-Policy', 'header' => 'Cross-Origin-Opener-Policy'],
        ['name' => 'Cross-Origin-Embedder-Policy', 'header' => 'Cross-Origin-Embedder-Policy'],
        ['name' => 'Cross-Origin-Resource-Policy', 'header' => 'Cross-Origin-Resource-Policy'],
    ];

    public function check(string $domain): SecurityHeaderData
    {
        $domain = $this->sanitizeDomain($domain);
        $url = "https://{$domain}";

        try {
            $response = Http::withOptions([
                'timeout' => self::TIMEOUT,
                'connect_timeout' => self::CONNECT_TIMEOUT,
                'verify' => false,
                'allow_redirects' => true,
            ])->get($url);

            $headers = $response->headers();

            $items = [];
            foreach (self::HEADERS as $definition) {
                $value = $this->findHeader($headers, $definition['header']);

                $items[] = new SecurityHeaderItem(
                    name: $definition['name'],
                    header: $definition['header'],
                    status: $this->evaluate($definition['header'], $value),
                    value: $value,
                );
            }

            return new SecurityHeaderData(domain: $domain, items: $items);
        } catch (ConnectionException $e) {
            throw new ConnectionTimeoutException($domain);
        } catch (\Throwable $e) {
            throw new SecurityHeaderException($domain, $e->getMessage());
        }
    }

    private function findHeader(array $headers, string $name): ?string
    {
        foreach ($headers as $key => $value) {
            if (strcasecmp((string) $key, $name) === 0) {
                if (is_array($value)) {
                    return implode(', ', $value);
                }

                return (string) $value;
            }
        }

        return null;
    }

    private function evaluate(string $header, ?string $value): SecurityHeaderStatus
    {
        if ($value === null || $value === '') {
            return SecurityHeaderStatus::Missing;
        }

        $lower = strtolower($value);

        return match ($header) {
            'Content-Security-Policy' => str_contains($lower, 'unsafe-inline') || str_contains($lower, 'unsafe-eval')
                ? SecurityHeaderStatus::Warning
                : SecurityHeaderStatus::Good,
            'Strict-Transport-Security' => str_contains($lower, 'max-age')
                ? SecurityHeaderStatus::Good
                : SecurityHeaderStatus::Warning,
            'X-Frame-Options' => str_contains($lower, 'allow-from')
                ? SecurityHeaderStatus::Warning
                : SecurityHeaderStatus::Good,
            'X-Content-Type-Options' => $lower === 'nosniff'
                ? SecurityHeaderStatus::Good
                : SecurityHeaderStatus::Warning,
            default => SecurityHeaderStatus::Good,
        };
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
