<?php

declare(strict_types=1);

use App\Http\Controllers\Api\DiagnosticController;
use App\Http\Controllers\DetailController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::prefix('api/diagnostic')->name('diagnostic.')->middleware('rate.limit.diag')->group(function () {
    Route::get('whois', [DiagnosticController::class, 'whois'])->name('whois');
    Route::get('dns', [DiagnosticController::class, 'dns'])->name('dns');
    Route::get('ssl', [DiagnosticController::class, 'ssl'])->name('ssl');
    Route::get('ip', [DiagnosticController::class, 'ip'])->name('ip');
    Route::get('propagation', [DiagnosticController::class, 'propagation'])->name('propagation');
    Route::get('response-time', [DiagnosticController::class, 'responseTime'])->name('response-time');
    Route::get('port-scan', [DiagnosticController::class, 'portScanner'])->name('port-scan');
    Route::get('http', [DiagnosticController::class, 'http'])->name('http');
    Route::get('security-header', [DiagnosticController::class, 'securityHeader'])->name('security-header');
    Route::post('save-history', [DiagnosticController::class, 'saveHistory'])->name('save-history');
});

Route::prefix('detail')->name('detail.')->group(function () {
    Route::get('whois', [DetailController::class, 'whois'])->name('whois');
    Route::get('dns', [DetailController::class, 'dns'])->name('dns');
    Route::get('ssl', [DetailController::class, 'ssl'])->name('ssl');
    Route::get('ip', [DetailController::class, 'ip'])->name('ip');
    Route::get('propagation', [DetailController::class, 'propagation'])->name('propagation');
    Route::get('http', [DetailController::class, 'http'])->name('http');
    Route::get('security-header', [DetailController::class, 'securityHeader'])->name('security-header');
});
