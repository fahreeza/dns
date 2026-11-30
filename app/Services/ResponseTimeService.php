<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\Services\ResponseTimeServiceInterface;
use App\DTOs\ResponseTimeData;
use App\Exceptions\ConnectionTimeoutException;
use Illuminate\Support\Facades\Http;

final readonly class ResponseTimeService implements ResponseTimeServiceInterface
{
    public function measure(string $domain): ResponseTimeData
    {
        $domain = $this->sanitizeDomain($domain);
        $url = "https://{$domain}";

        $samples = [];
        $maxSamples = 5;

        for ($i = 0; $i < $maxSamples; $i++) {
            $start = microtime(true);

            try {
                Http::withOptions([
                    'timeout' => 10,
                    'connect_timeout' => 5,
                    'verify' => false,
                ])->head($url);
            } catch (\Exception $e) {
            }

            $elapsed = (microtime(true) - $start) * 1000;
            $samples[] = $elapsed;
        }

        $validSamples = array_filter($samples, fn($s) => $s < 10000);

        if (empty($validSamples)) {
            $validSamples = $samples;
        }

        return new ResponseTimeData(
            domain: $domain,
            min: min($validSamples),
            max: max($validSamples),
            average: array_sum($validSamples) / count($validSamples),
            samples: $samples,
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
