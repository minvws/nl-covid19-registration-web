<?php

declare(strict_types=1);

use App\Http\Controllers\VaccinationApiController;
use Illuminate\Support\Facades\Route;

Route::group(["prefix" => 'v1'], function () {
    Route::get('pubkey', [VaccinationApiController::class, 'getPubkey'])->name("api.v1.pubkey");

    Route::middleware(['api'])->group(function () {
        Route::post('upload', [VaccinationApiController::class, 'upload'])->name("api.v1.upload");
        Route::get('notifications', [VaccinationApiController::class, 'getNotifications'])
            ->name("api.v1.notifications");
        Route::post('notifications/markResolved', [VaccinationApiController::class, 'markNotificationResolved'])
            ->name("api.v1.notification.resolve");
    });
});
