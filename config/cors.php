<?php

$frontendUrl = env('FRONTEND_URL');

$allowedOrigins = array_values(array_unique(array_filter([
    'http://localhost:3000',
    'http://127.0.0.1:3000',
    is_string($frontendUrl) && $frontendUrl !== '' ? rtrim($frontendUrl, '/') : null,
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
