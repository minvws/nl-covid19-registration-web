<?php

declare(strict_types=1);

return [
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
    'password-reset/email' => env('FEAT_PASSWORD_RESET_BY_EMAIL') ?? false,
];
