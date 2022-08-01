<?php

declare(strict_types=1);

return [
    'inspection-requests/*' => env('FEAT_INSPECTION_REQUESTS') ?? false,
    'inspection-requests' => env('FEAT_INSPECTION_REQUESTS') ?? false,
    'dossier/create' => env('FEAT_DOSSIER_CREATE') ?? false,
    'dossier' => env('FEAT_DOSSIER_CREATE') ?? false,
    'vaccinations/create' => env('FEAT_VACCINATION_CREATE') ?? false,
    'vaccinations' => env('FEAT_VACCINATION_CREATE') ?? false,
];
