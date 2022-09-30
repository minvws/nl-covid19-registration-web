<?php

declare(strict_types=1);

return [
    'mock' => env('BAG_MOCK', false),
    'endpoint' => env('BAG_ENDPOINT', 'https://api.bag.kadaster.nl/lvbag/individuelebevragingen/v2/'),
    'token' => env('BAG_TOKEN', ''),
];
