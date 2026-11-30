<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\Services\PortScannerServiceInterface;
use App\DTOs\PortResult;
use App\DTOs\PortScanData;
use App\Enums\PortStatus;
use App\Exceptions\DiagnosticException;
use App\Exceptions\NxDomainException;

final readonly class PortScannerService implements PortScannerServiceInterface
{
    private const TIMEOUT = 2;

    /** @var array<int, string> */
    private const KNOWN_PORTS = [
        21 => 'FTP',
        22 => 'SSH',
        25 => 'SMTP',
        53 => 'DNS',
        80 => 'HTTP',
        110 => 'POP3',
        143 => 'IMAP',
        443 => 'HTTPS',
        465 => 'SMTPS',
        587 => 'SMTP Submission',
        993 => 'IMAPS',
        995 => 'POP3S',
        2082 => 'cPanel',
        2083 => 'cPanel (SSL)',
        2086 => 'WHM',
        2087 => 'WHM (SSL)',
        2095 => 'Webmail',
        2096 => 'Webmail (SSL)',
        3306 => 'MySQL',
        5432 => 'PostgreSQL',
    ];

    /** @var array<string, int[]> */
    private const PROFILES = [
        'common' => [21, 22, 25, 53, 80, 110, 143, 443, 465, 587, 993, 995],
        'panel' => [21, 22, 80, 443, 2082, 2083, 2086, 2087, 2095, 2096],
        'email' => [25, 110, 143, 465, 587, 993, 995],
    ];

    public function scan(string $target, string $profile = 'common', array $customPorts = []): PortScanData
    {
        $target = $this->sanitizeTarget($target);
        $ip = $this->resolveTarget($target);
        $ports = $this->resolvePorts($profile, $customPorts);

        $results = [];
        foreach ($ports as $port => $service) {
            $results[] = new PortResult(
                port: $port,
                service: $service,
                status: $this->checkPort($ip, $port),
            );
        }

        return new PortScanData(
            host: $target,
            ip: $ip,
            profile: $profile,
            ports: $results,
        );
    }

    private function resolveTarget(string $target): string
    {
        if (filter_var($target, FILTER_VALIDATE_IP)) {
            return $target;
        }

        $ip = gethostbyname($target);
        if ($ip === $target) {
            throw new NxDomainException($target);
        }

        return $ip;
    }

    /** @return array<int, string> */
    private function resolvePorts(string $profile, array $customPorts): array
    {
        if ($profile === 'custom') {
            $ports = [];
            foreach ($customPorts as $port) {
                $port = (int) $port;
                if ($port < 1 || $port > 65535) {
                    continue;
                }
                $ports[$port] = self::KNOWN_PORTS[$port] ?? "Port {$port}";
            }

            if (empty($ports)) {
                throw new DiagnosticException(
                    message: 'No valid ports specified',
                    friendlyMessage: 'Tidak ada port valid yang ditentukan.',
                    errorCode: 'INVALID_PORTS',
                );
            }

            return $ports;
        }

        $profilePorts = self::PROFILES[$profile] ?? self::PROFILES['common'];

        $ports = [];
        foreach ($profilePorts as $port) {
            $ports[$port] = self::KNOWN_PORTS[$port] ?? "Port {$port}";
        }

        return $ports;
    }

    private function checkPort(string $host, int $port): PortStatus
    {
        $errno = 0;
        $errstr = '';

        $socket = @stream_socket_client(
            'tcp://' . $this->formatHost($host) . ':' . $port,
            $errno,
            $errstr,
            self::TIMEOUT,
        );

        if (is_resource($socket)) {
            fclose($socket);

            return PortStatus::Open;
        }

        return $errno === 110 ? PortStatus::Filtered : PortStatus::Closed;
    }

    private function formatHost(string $host): string
    {
        return filter_var($host, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6) ? "[{$host}]" : $host;
    }

    private function sanitizeTarget(string $target): string
    {
        $target = strtolower(trim($target));
        $target = preg_replace('#^https?://#', '', $target);
        $target = rtrim($target, '/');
        $target = strtok($target, '/');

        return $target;
    }
}
