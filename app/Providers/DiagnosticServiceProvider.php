<?php

declare(strict_types=1);

namespace App\Providers;

use App\Contracts\Services\DnsServiceInterface;
use App\Contracts\Services\HttpServiceInterface;
use App\Contracts\Services\IpServiceInterface;
use App\Contracts\Services\PortScannerServiceInterface;
use App\Contracts\Services\PropagationServiceInterface;
use App\Contracts\Services\ResponseTimeServiceInterface;
use App\Contracts\Services\ReverseDnsServiceInterface;
use App\Contracts\Services\SecurityHeaderServiceInterface;
use App\Contracts\Services\SslServiceInterface;
use App\Contracts\Services\WhoisServiceInterface;
use App\Services\DnsService;
use App\Services\HttpService;
use App\Services\IpService;
use App\Services\PortScannerService;
use App\Services\PropagationService;
use App\Services\ResponseTimeService;
use App\Services\ReverseDnsService;
use App\Services\SecurityHeaderService;
use App\Services\SslService;
use App\Services\WhoisService;
use Illuminate\Support\ServiceProvider;

class DiagnosticServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(WhoisServiceInterface::class, WhoisService::class);
        $this->app->bind(DnsServiceInterface::class, DnsService::class);
        $this->app->bind(SslServiceInterface::class, SslService::class);
        $this->app->bind(IpServiceInterface::class, IpService::class);
        $this->app->bind(PropagationServiceInterface::class, PropagationService::class);
        $this->app->bind(ResponseTimeServiceInterface::class, ResponseTimeService::class);
        $this->app->bind(ReverseDnsServiceInterface::class, ReverseDnsService::class);
        $this->app->bind(PortScannerServiceInterface::class, PortScannerService::class);
        $this->app->bind(HttpServiceInterface::class, HttpService::class);
        $this->app->bind(SecurityHeaderServiceInterface::class, SecurityHeaderService::class);
    }

    public function boot(): void
    {
        //
    }
}
