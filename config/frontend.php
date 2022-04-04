<?php

declare(strict_types=1);

return [
    // Time in seconds before system automatically logs you out
    'idle_timeout'   => env('IDLE_TIMEOUT', 7200),

    // Time in seconds the countdown timer displayed before logging out
    'idle_countdown' => env('IDLE_COUNTDOWN', 30),

    // Time in seconds before the first notification poll will occur
    'idle_timer'     => env('IDLE_TIMER', 300),

    // Time in seconds between polling for new notifications
    'idle_polling'   => env('IDLE_POLLING', 30),
];
