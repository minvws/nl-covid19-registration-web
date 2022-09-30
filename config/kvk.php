<?php

declare(strict_types=1);

return [
    'mock' => env('KVK_MOCK', false),
    'endpoint' => env('KVK_ENDPOINT', 'https://api.kvk.nl/api/v1/zoeken'),
    'apikey' => env('KVK_APIKEY', ''),
    'cert' => env('KVK_CERT', ''),
];
