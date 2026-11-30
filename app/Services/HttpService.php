<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\Services\HttpServiceInterface;
use App\DTOs\HttpData;
use App\Exceptions\ConnectionTimeoutException;
use App\Exceptions\HttpCheckException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

final readonly class HttpService implements HttpServiceInterface
{
    private const TIMEOUT = 10;

    private const CONNECT_TIMEOUT = 5;

    private const MAX_REDIRECTS = 5;

    public function check(string $domain): HttpData
    {
        $domain = $this->sanitizeDomain($domain);
        $currentUrl = "https://{$domain}";

        try {
            $response = null;
            $redirects = [];

            for ($i = 0; $i <= self::MAX_REDIRECTS; $i++) {
                $response = Http::withOptions([
                    'timeout' => self::TIMEOUT,
                    'connect_timeout' => self::CONNECT_TIMEOUT,
                    'verify' => false,
                    'allow_redirects' => false,
                ])->get($currentUrl);

                $status = $response->status();

                if (in_array($status, [301, 302, 303, 307, 308], true)) {
                    $location = $response->header('Location');

                    if ($location !== null && $location !== '') {
                        $redirects[] = $location;
                        $currentUrl = $this->resolveUrl($currentUrl, $location);

                        continue;
                    }
                }

                break;
            }

            $stats = $response->handlerStats();
            $hsts = $response->header('Strict-Transport-Security');

            return new HttpData(
                domain: $domain,
                url: $currentUrl,
                statusCode: $response->status(),
                statusText: $this->statusText($response->status()),
                httpVersion: $this->mapHttpVersion($stats['http_version'] ?? null),
                redirects: $redirects,
                server: $response->header('Server'),
                contentType: $response->header('Content-Type'),
                compression: $response->header('Content-Encoding'),
                hsts: $hsts !== null && $hsts !== '' ? true : null,
                hstsValue: $hsts,
                poweredBy: $response->header('X-Powered-By'),
            );
        } catch (ConnectionException $e) {
            throw new ConnectionTimeoutException($domain);
        } catch (\Throwable $e) {
            throw new HttpCheckException($domain, $e->getMessage());
        }
    }

    private function mapHttpVersion(mixed $version): ?string
    {
        return match ((int) $version) {
            1 => 'HTTP/1.0',
            2 => 'HTTP/1.1',
            3, 4, 5 => 'HTTP/2',
            30 => 'HTTP/3',
            default => $version !== null ? "HTTP/{$version}" : null,
        };
    }

    private function statusText(int $status): ?string
    {
        return \Symfony\Component\HttpFoundation\Response::$statusTexts[$status] ?? null;
    }

    private function resolveUrl(string $base, string $location): string
    {
        if (preg_match('#^https?://#i', $location)) {
            return $location;
        }

        return rtrim($base, '/') . '/' . ltrim($location, '/');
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
