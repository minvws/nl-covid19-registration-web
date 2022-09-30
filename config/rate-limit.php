<?php

declare(strict_types=1);

return [
    'web' => [
        'enabled' => env('RATE_LIMIT_WEB_ENABLED', true),
        'requests_per_minute' => env('RATE_LIMIT_WEB_REQUESTS_PER_MINUTE', 60),
    ]
];
