<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | Notification users
    |--------------------------------------------------------------------------
    |
    | Here you can specify users that you allow creating notifications.
    |
    */
    'users' => explode(',', env('NOTIFICATION_USERS', '')),
];
