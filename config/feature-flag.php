<?php

declare(strict_types=1);

return [
    'inspection-requests/*' => env('FEAT_INSPECTION_REQUESTS') ?? false,
    'inspection-requests' => env('FEAT_INSPECTION_REQUESTS') ?? false,
    'dossier/lookup' => env('FEAT_DOSSIER_LOOKUP', env('FEAT_DOSSIER_CREATE')) ?? false,
    'dossier/import' => env('FEAT_DOSSIER_IMPORT', env('FEAT_DOSSIER_CREATE')) ?? false,
    'dossier/create' => env('FEAT_DOSSIER_CREATE') ?? false,
    'dossier' => env('FEAT_DOSSIER_CREATE') ?? false,
    'vaccinations/dossier' => env('FEAT_DOSSIER_CREATE') ?? false,
    'vaccinations/validate' => env('FEAT_VACCINATION_CREATE') || env('FEAT_DOSSIER_CREATE'),
    'vaccinations/import' => env('FEAT_VACCINATION_IMPORT', env('FEAT_VACCINATION_CREATE')) ?? false,
    'vaccinations/create' => env('FEAT_VACCINATION_CREATE') ?? false,
    'vaccinations/create-old' => env('FEAT_VACCINATION_CREATE') ?? false,
    'vaccinations' => env('FEAT_VACCINATION_CREATE') ?? false,
];
