<?php

$frontendUrl = env('FRONTEND_URL', 'https://winwinsolutions.lk');
$extraOrigins = array_map(
    static fn (string $origin): string => rtrim(trim($origin), '/'),
    array_filter(explode(',', (string) env('CORS_ALLOWED_ORIGINS', '')))
);

$allowedOrigins = array_values(array_unique(array_filter([
    'https://winwinsolutions.lk',
    'https://www.winwinsolutions.lk',
    'http://localhost:3000',
    'http://127.0.0.1:3000',
    is_string($frontendUrl) && $frontendUrl !== '' ? rtrim($frontendUrl, '/') : null,
    ...$extraOrigins,
])));

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    */

    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    'allowed_methods' => ['*'],

    'allowed_origins' => $allowedOrigins,

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => ['Content-Disposition'],

    'max_age' => 0,

    'supports_credentials' => true,

];
