<?php

declare(strict_types=1);

use App\Http\Controllers\Api\LoginStatsController;
use App\Http\Middleware\Api\UziPilotLoginStatsAuthMiddleware;
use Illuminate\Support\Facades\Route;

if (config('login-stats.enabled') === true) {
    Route::get('/login-stats', LoginStatsController::class)
        ->name('login-stats');
}

if (config('login-stats.uzipilot_enabled') === true) {
    Route::get('/uzipilot-login-stats', [LoginStatsController::class, 'uziPilotStats'])
        ->middleware(UziPilotLoginStatsAuthMiddleware::class)
        ->name('uzipilot-login-stats');
}
