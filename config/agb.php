<?php

declare(strict_types=1);

return [
    'mock_enabled' => env('AGB_MOCK', false),
    'http' => [
        'endpoint' => env('AGB_ENDPOINT', ''),
        'timeout' => env('AGB_TIMEOUT', 60),
        'connect_timeout' => env('AGB_CONNECT_TIMEOUT', 30),
        'ssl_cert' => env('AGB_SSL_CERT', ''),
        'ssl_key' => env('AGB_SSL_KEY', ''),
        'authorization' => env('AGB_AUTHORIZATION', ''),
    ]
];
