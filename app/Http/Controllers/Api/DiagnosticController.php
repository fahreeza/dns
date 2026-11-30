<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Contracts\Services\DnsServiceInterface;
use App\Contracts\Services\HttpServiceInterface;
use App\Contracts\Services\IpServiceInterface;
use App\Contracts\Services\PortScannerServiceInterface;
use App\Contracts\Services\PropagationServiceInterface;
use App\Contracts\Services\ResponseTimeServiceInterface;
use App\Contracts\Services\SecurityHeaderServiceInterface;
use App\Contracts\Services\SslServiceInterface;
use App\Contracts\Services\WhoisServiceInterface;
use App\Exceptions\ConnectionTimeoutException;
use App\Exceptions\DiagnosticException;
use App\Exceptions\DnsLookupException;
use App\Exceptions\HttpCheckException;
use App\Exceptions\InvalidDomainException;
use App\Exceptions\NxDomainException;
use App\Exceptions\SecurityHeaderException;
use App\Exceptions\SslNotFoundException;
use App\Exceptions\WhoisLookupException;
use App\Http\Controllers\Controller;
use App\Http\Requests\DiagnosticRequest;
use App\Models\SearchHistory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class DiagnosticController extends Controller
{
    public function __construct(
        private readonly WhoisServiceInterface $whois,
        private readonly DnsServiceInterface $dns,
        private readonly SslServiceInterface $ssl,
        private readonly IpServiceInterface $ip,
        private readonly PropagationServiceInterface $propagation,
        private readonly ResponseTimeServiceInterface $responseTime,
        private readonly PortScannerServiceInterface $portScanner,
        private readonly HttpServiceInterface $http,
        private readonly SecurityHeaderServiceInterface $securityHeader,
    ) {}

    public function whois(DiagnosticRequest $request): JsonResponse
    {
        try {
            $domain = $request->domain();
            $this->validateDomain($domain);
            $data = $this->whois->lookup($domain);

            return response()->json(['success' => true, 'data' => $data]);
        } catch (WhoisLookupException|InvalidDomainException $e) {
            return $this->errorResponse($e);
        } catch (\Throwable $e) {
            return $this->errorResponse(new WhoisLookupException($request->domain(), $e->getMessage()));
        }
    }

    public function dns(DiagnosticRequest $request): JsonResponse
    {
        try {
            $domain = $request->domain();
            $this->validateDomain($domain);
            $data = $this->dns->resolve($domain);

            return response()->json(['success' => true, 'data' => $data]);
        } catch (DnsLookupException|InvalidDomainException $e) {
            return $this->errorResponse($e);
        } catch (\Throwable $e) {
            return $this->errorResponse(new DnsLookupException($request->domain(), $e->getMessage()));
        }
    }

    public function ssl(DiagnosticRequest $request): JsonResponse
    {
        try {
            $domain = $request->domain();
            $this->validateDomain($domain);
            $data = $this->ssl->check($domain);

            return response()->json(['success' => true, 'data' => $data]);
        } catch (SslNotFoundException|InvalidDomainException $e) {
            return $this->errorResponse($e);
        } catch (\Throwable $e) {
            return $this->errorResponse(new SslNotFoundException($request->domain()));
        }
    }

    public function ip(DiagnosticRequest $request): JsonResponse
    {
        try {
            $domain = $request->domain();
            $this->validateDomain($domain);
            $data = $this->ip->resolve($domain);

            return response()->json(['success' => true, 'data' => $data]);
        } catch (NxDomainException|InvalidDomainException $e) {
            return $this->errorResponse($e);
        } catch (\Throwable $e) {
            return $this->errorResponse(new NxDomainException($request->domain()));
        }
    }

    public function propagation(DiagnosticRequest $request): JsonResponse
    {
        try {
            $domain = $request->domain();
            $this->validateDomain($domain);
            $data = $this->propagation->check($domain);

            return response()->json(['success' => true, 'data' => $data]);
        } catch (\Throwable $e) {
            return $this->errorResponse(new DiagnosticException(
                message: $e->getMessage(),
                friendlyMessage: 'Gagal melakukan propagation check.',
                errorCode: 'PROPAGATION_ERROR',
            ));
        }
    }

    public function responseTime(DiagnosticRequest $request): JsonResponse
    {
        try {
            $domain = $request->domain();
            $this->validateDomain($domain);
            $data = $this->responseTime->measure($domain);

            return response()->json(['success' => true, 'data' => $data]);
        } catch (ConnectionTimeoutException|InvalidDomainException $e) {
            return $this->errorResponse($e);
        } catch (\Throwable $e) {
            return $this->errorResponse(new ConnectionTimeoutException($request->domain()));
        }
    }

    public function portScanner(DiagnosticRequest $request): JsonResponse
    {
        try {
            $target = $request->domain();
            if (! filter_var($target, FILTER_VALIDATE_IP)) {
                $this->validateDomain($target);
            }

            $profile = (string) $request->query('profile', 'common');
            $customPorts = array_filter(
                array_map('intval', explode(',', (string) $request->query('ports', '')))
            );

            $data = $this->portScanner->scan($target, $profile, $customPorts);

            return response()->json(['success' => true, 'data' => $data]);
        } catch (NxDomainException|InvalidDomainException|DiagnosticException $e) {
            return $this->errorResponse($e);
        } catch (\Throwable $e) {
            return $this->errorResponse(new NxDomainException($request->domain()));
        }
    }

    public function http(DiagnosticRequest $request): JsonResponse
    {
        try {
            $domain = $request->domain();
            $this->validateDomain($domain);
            $data = $this->http->check($domain);

            return response()->json(['success' => true, 'data' => $data]);
        } catch (ConnectionTimeoutException|InvalidDomainException|HttpCheckException $e) {
            return $this->errorResponse($e);
        } catch (\Throwable $e) {
            return $this->errorResponse(new HttpCheckException($request->domain(), $e->getMessage()));
        }
    }

    public function securityHeader(DiagnosticRequest $request): JsonResponse
    {
        try {
            $domain = $request->domain();
            $this->validateDomain($domain);
            $data = $this->securityHeader->check($domain);

            return response()->json(['success' => true, 'data' => $data]);
        } catch (ConnectionTimeoutException|InvalidDomainException|SecurityHeaderException $e) {
            return $this->errorResponse($e);
        } catch (\Throwable $e) {
            return $this->errorResponse(new SecurityHeaderException($request->domain(), $e->getMessage()));
        }
    }

    public function saveHistory(Request $request): JsonResponse
    {
        $request->validate([
            'domain' => ['required', 'string', 'max:255'],
            'resolved_ip' => ['nullable', 'string', 'max:45'],
            'ssl_status' => ['nullable', 'string', 'max:50'],
            'http_status' => ['nullable', 'integer', 'min:100', 'max:599'],
        ]);

        SearchHistory::create([
            'domain' => $request->input('domain'),
            'resolved_ip' => $request->input('resolved_ip'),
            'ssl_status' => $request->input('ssl_status'),
            'http_status' => $request->input('http_status'),
            'checked_at' => now(),
            'user_ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return response()->json(['success' => true]);
    }

    private function validateDomain(string $domain): void
    {
        if (empty($domain) || strlen($domain) > 253) {
            throw new InvalidDomainException($domain);
        }

        $labelRegex = '/^(?!-)[a-z0-9-]{1,63}(?<!-)$/';
        $parts = explode('.', $domain);

        if (count($parts) < 1) {
            throw new InvalidDomainException($domain);
        }

        foreach ($parts as $label) {
            if (! preg_match($labelRegex, $label)) {
                throw new InvalidDomainException($domain);
            }
        }
    }

    private function errorResponse(DiagnosticException $e): JsonResponse
    {
        return response()->json([
            'success' => false,
            'error' => $e->getMessage(),
            'code' => $e->errorCode,
            'friendly_message' => $e->friendlyMessage,
        ]);
    }
}
