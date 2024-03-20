<?php

declare(strict_types=1);

return [
    /**
     * Allow registration of new admins.
     */
    'enabled' => env('REGISTRATION_ENABLED', true),
    'redirect_url' => env('REGISTRATION_REDIRECT_URL', 'https://brba.nl'),
];
