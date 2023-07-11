<?php

declare(strict_types=1);

return [
    /**
     * When not enabled we do not check if the AGB code is valid and always return valid.
     */
    'enabled' => env('AGB_ENABLED', false),

    /**
     * When AGB_ENABLED then you can choose AGB_MOCK or AGB_ENDPOINT.
     * With AGB_MOCK=true the mock is enabled and the AGB_ENDPOINT is ignored.
     * See \App\Services\AgbService\MockProvider for the available mocked agb codes.
     */
    'mock_enabled' => env('AGB_MOCK', false),

    /**
     * When mock is not enabled then we fetch the AGB data from the endpoint.
     * Here you can configure the Vektis endpoint to fetch the AGB data from.
     */
    'http' => [
        'endpoint' => env('AGB_ENDPOINT', ''),
        'timeout' => env('AGB_TIMEOUT', 60),
        'connect_timeout' => env('AGB_CONNECT_TIMEOUT', 30),
        'ssl_cert' => env('AGB_SSL_CERT', ''),
        'ssl_key' => env('AGB_SSL_KEY', ''),
        'authorization' => env('AGB_AUTHORIZATION', ''),
    ]
];
