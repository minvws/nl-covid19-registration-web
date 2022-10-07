<?php

declare(strict_types=1);

use App\Http\Controllers\DossierController;

Route::resource('dossier', DossierController::class)->only([
    'create',
    'store',
])->parameters([
    'dossier' => 'dossier'
])->middleware('feature-flag');

Route::get('/dossier/import', [
    DossierController::class,
    'getImport'
])->name('dossier.import');

Route::post('/dossier/import', [
    DossierController::class,
    'import'
])->name('dossier.import');

Route::post('/dossier/lookup', [
    DossierController::class,
    'lookup'
])->name('dossier.lookup');
