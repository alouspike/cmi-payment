<?php

use Alouspike\CmiPayment\Http\Controllers\CmiCallbackController;
use Illuminate\Support\Facades\Route;

$prefix = config('cmi.route_prefix', 'cmi');

// Determine the CSRF middleware class (Laravel 10 vs 11+)
$csrfMiddleware = class_exists(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class)
    ? \Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class
    : 'csrf';

Route::post("{$prefix}/callback", [CmiCallbackController::class, 'callback'])
    ->name('cmi.callback')
    ->withoutMiddleware([$csrfMiddleware]);

Route::post("{$prefix}/ok", [CmiCallbackController::class, 'ok'])
    ->name('cmi.ok')
    ->withoutMiddleware([$csrfMiddleware]);

Route::post("{$prefix}/fail", [CmiCallbackController::class, 'fail'])
    ->name('cmi.fail')
    ->withoutMiddleware([$csrfMiddleware]);
