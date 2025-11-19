<?php

declare(strict_types=1);

use App\Http\Controllers\Api\LoginStatsController;
use Illuminate\Support\Facades\Route;

if (config('login-stats.enabled') === true) {
    Route::get('/login-stats', LoginStatsController::class)
        ->name('login-stats');
}
