<?php

declare(strict_types=1);

use App\Http\Controllers\VaccinationController;

Route::resource('vaccinations', VaccinationController::class)->only([
    'create',
    'store'
])->parameters([
    'vaccinations' => 'vaccination'
]);

Route::get('/vaccinations/create-old', [VaccinationController::class, 'createOld'])
->name('vaccinations.create-old');

Route::get('/vaccinations/import', [
    VaccinationController::class,
    'getImport'
])->name('vaccinations.import');

Route::post('/vaccinations/import', [
    VaccinationController::class,
    'import'
]);

Route::post('/vaccinations/validate', [
    VaccinationController::class,
    'validateVaccinations'
])->name('vaccinations.validate');

Route::get('/vaccinations/dossier', [
    VaccinationController::class,
    'createDossierVaccination'
])->name('vaccinations.dossier.create');

Route::post('/vaccinations/dossier', [
    VaccinationController::class,
    'storeDossierVaccination'
])->name('vaccinations.dossier.store');
