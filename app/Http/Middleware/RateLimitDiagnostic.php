<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Response;

class RateLimitDiagnostic
{
    public function handle(Request $request, Closure $next): Response
    {
        $key = 'diagnostic:' . $request->ip();

        if (RateLimiter::tooManyAttempts($key, 20)) {
            return response()->json([
                'success' => false,
                'error' => 'Too many requests',
                'code' => 'RATE_LIMIT',
                'friendly_message' => 'Terlalu banyak permintaan. Silakan coba lagi dalam 1 menit.',
            ], 429);
        }

        RateLimiter::hit($key, 60);

        return $next($request);
    }
}
