<?php

use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Laravel\Sanctum\Http\Middleware\AuthenticateSession;
use Laravel\Sanctum\Sanctum;

$frontendUrl = env('FRONTEND_URL');
$frontendHost = '';

if (is_string($frontendUrl) && $frontendUrl !== '') {
    $parsedHost = parse_url($frontendUrl, PHP_URL_HOST);
    $parsedPort = parse_url($frontendUrl, PHP_URL_PORT);

    if (is_string($parsedHost) && $parsedHost !== '') {
        $frontendHost = ',' . $parsedHost . ($parsedPort ? ':' . $parsedPort : '');
    }
}

return [

    /*
    |--------------------------------------------------------------------------
    | Stateful Domains
    |--------------------------------------------------------------------------
    */

    'stateful' => array_values(array_unique(array_filter(explode(',', env('SANCTUM_STATEFUL_DOMAINS', sprintf(
        '%s%s%s',
        'winwinsolutions.lk,www.winwinsolutions.lk,api.winwinsolutions.lk,localhost,localhost:3000,127.0.0.1,127.0.0.1:3000,127.0.0.1:8000,::1',
        $frontendHost,
        Sanctum::currentApplicationUrlWithPort(),
    )))))),

    /*
    |--------------------------------------------------------------------------
    | Sanctum Guards
    |--------------------------------------------------------------------------
    */

    'guard' => ['web'],

    /*
    |--------------------------------------------------------------------------
    | Expiration Minutes
    |--------------------------------------------------------------------------
    */

    'expiration' => null,

    /*
    |--------------------------------------------------------------------------
    | Token Prefix
    |--------------------------------------------------------------------------
    */

    'token_prefix' => env('SANCTUM_TOKEN_PREFIX', ''),

    /*
    |--------------------------------------------------------------------------
    | Sanctum Middleware
    |--------------------------------------------------------------------------
    */

    'middleware' => [
        'authenticate_session' => AuthenticateSession::class,
        'encrypt_cookies' => EncryptCookies::class,
        'validate_csrf_token' => ValidateCsrfToken::class,
    ],

];
