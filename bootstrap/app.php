<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Trust reverse-proxy / Cloudflare headers (X-Forwarded-Proto, X-Forwarded-For, Host)
        // so HTTPS URL generation, signed URLs, and Livewire uploads work behind Cloudflare Full (strict).
        $middleware->trustProxies(
            at: '*',
            headers: Request::HEADER_X_FORWARDED_FOR
                | Request::HEADER_X_FORWARDED_HOST
                | Request::HEADER_X_FORWARDED_PORT
                | Request::HEADER_X_FORWARDED_PROTO
        );

        // Never allow search engines to index api.winwinsolutions.lk (API, Filament admin, downloads).
        $middleware->append(\App\Http\Middleware\AddNoIndexHeader::class);

        $middleware->statefulApi();

        $middleware->validateCsrfTokens(except: [
            'api/v1/inquiries',
            'api/v1/auth/token',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(function (Request $request, Throwable $e): bool {
            return $request->is('api/*') || $request->expectsJson();
        });
    })->create();
