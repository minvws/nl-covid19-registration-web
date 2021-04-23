<?php

use App\Http\Controllers\InspectionRequestController;

return [
    'login' => 'login',
    'logout' => 'logout',
    'vaccinations' => 'vaccinations',
    'dossier' => 'dossier',
    'users' => 'users',
    'notifications' => 'notifications',
    'uzi' => [
        'domain' => env('UZI_DOMAIN'),
    ],
    InspectionRequestController::INSPECTION_REQUESTS => InspectionRequestController::INSPECTION_REQUESTS,
];
