<?php

declare(strict_types=1);

use App\Http\Controllers\VaccinationApiController;
use App\Http\Middleware\RequirePubkeyHeaderAndUziCertificate;
use Illuminate\Support\Facades\Route;

Route::group(["prefix" => 'v1'], function () {
    Route::get('pubkey', [VaccinationApiController::class, 'getPubkey'])->name("m2m.v1.pubkey");

    Route::middleware([RequirePubkeyHeaderAndUziCertificate::class])->group(function () {
        Route::post('upload', [VaccinationApiController::class, 'upload'])->name("m2m.v1.upload");
        Route::get('notifications', [VaccinationApiController::class, 'getNotifications'])
            ->name("m2m.v1.notifications");
        Route::post('notifications/markResolved', [VaccinationApiController::class, 'markNotificationResolved'])
            ->name("m2m.v1.notification.resolve");
    });
});
