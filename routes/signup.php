<?php

declare(strict_types=1);

use App\Http\Controllers\Signup\MainController;
use App\Http\Controllers\Signup\OrganisationController;
use App\Http\Controllers\Signup\PhysicianController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Signup Routes
|--------------------------------------------------------------------------
|
| Here are the signup routes for this application.
|
*/

Route::get('/', [MainController::class, 'index'])->name('index');

Route::prefix("instelling")->group(function () {
    Route::get('/', [OrganisationController::class, 'index'])->name('organisation.index');
    Route::post('/', [OrganisationController::class, 'confirm'])->name('organisation.confirm');
    Route::post('/confirm', [OrganisationController::class, 'store'])->name('organisation.store');
    Route::get('/print', [OrganisationController::class, 'printRequest'])->name('organisation.print');
});

Route::prefix("arts")->group(function () {
    Route::get('/', [PhysicianController::class, 'index'])->name('physician.index');
    Route::post('/', [PhysicianController::class, 'confirm'])->name('physician.confirm');
    Route::post('/confirm', [PhysicianController::class, 'store'])->name('physician.store');
    Route::get('/print', [PhysicianController::class, 'printRequest'])->name('physician.print');
});
