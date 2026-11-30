<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\View\View;

final class DetailController extends Controller
{
    public function whois(): View
    {
        return view('detail.whois');
    }

    public function dns(): View
    {
        return view('detail.dns');
    }

    public function ssl(): View
    {
        return view('detail.ssl');
    }

    public function ip(): View
    {
        return view('detail.ip');
    }

    public function propagation(): View
    {
        return view('detail.propagation');
    }

    public function http(): View
    {
        return view('detail.http');
    }

    public function securityHeader(): View
    {
        return view('detail.security-header');
    }
}
