<?php

declare(strict_types=1);

return [
    'web' => [
        'enabled' => env('RATE_LIMIT_WEB_ENABLED', true),
        'requests_per_minute' => env('RATE_LIMIT_WEB_REQUESTS_PER_MINUTE', 60),
        'login_requests_per_minute' => env('RATE_LIMIT_WEB_LOGIN_REQUESTS_PER_MINUTE', 5),
        'two_factor_requests_per_minute' => env('RATE_LIMIT_WEB_TWO_FACTOR_REQUESTS_PER_MINUTE', 5),
    ]
];
