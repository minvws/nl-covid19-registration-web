<?php

declare(strict_types=1);

return [
    /**
     * This will enable of disable the login stats route.
     */
    'enabled' => env('LOGIN_STATS_ENABLED', true),

    /**
     * This will enable of disable the uzi pilot login stats route.
     */
    'uzipilot_enabled' => env('LOGIN_STATS_UZIPILOT_ENABLED', false),

    /**
     * This will set authentication on the uzi pilot login stats route.
     */
    'uzipilot_auth' => [
        'enabled' => env('LOGIN_STATS_UZIPILOT_AUTH_ENABLED', false),

        /**
         * This will set the user for the uzi pilot login stats route.
         */
        'user' => env('LOGIN_STATS_UZIPILOT_AUTH_USER', ''),

        /**
         * This is the password that will be used to authenticate the uzipilot login stats route.
         */
        'password' => env('LOGIN_STATS_UZIPILOT_AUTH_PASSWORD', ''),
    ],
];
