<?php

declare(strict_types=1);

use App\Http\Controllers\AssetController;
use App\Http\Controllers\Auth\UziPasAuthController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\GeneralNotificationController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UziWhitelistController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/login');
});

Route::middleware(['auth', 'verified', '2fa', 'active'])->group(function () {
    Route::get('/js/{file}', [AssetController::class, 'js'])->name('js');
    Route::get('/pdf/{file}', [AssetController::class, 'pdf'])->name('pdf');

    Route::get('/user/profile', function () {
        // Only allow change password page when user can actually change password
        if (Auth::user() && Auth::user()->canChangePassword()) {
            return view('profile.show')->with('user', Auth::user());
        }
        return redirect('home');
    })->name('profile.show');

    Route::post('/users.change-password', [UserController::class, 'changePassword'])
        ->name('users.change-password');

    Route::middleware(['password.chosen'])->group(function () {
        // Home page
        Route::get('/home', function () {
            return view('home');
        })->name('home');

        include "web/notifications.php";

        Route::post('/users.close-account', [UserController::class, 'closeAccount'])
            ->name('users.close-account');

        if (config('app.mode') === 'BRBA') {
            Route::get('/documentatie', [DocumentController::class, 'index'])->name('documents.index');
        }

        if (config('app.mode') === 'ZKVI') {
            Route::middleware('auditor')->group(function () {
                include "web/inspection-requests.php";
                include "web/audit-trail.php";
            });
        }

        Route::middleware('admin')->group(function () {
            include "web/users.php";

            if (config('app.mode') === 'BRBA') {
                Route::resource('uzi-whitelist', UziWhitelistController::class)->only([
                    'create',
                    'store',
                ]);
                Route::post('/uzi-whitelist.toggle-active/{uziWhitelist}', [
                    UziWhitelistController::class, 'toggleActive'
                ])->name('uzi-whitelist.toggle-active');
            }

            Route::middleware(['general-notifications'])->group(function () {
                Route::resource('general-notifications', GeneralNotificationController::class)
                    ->parameter('general-notifications', 'notification')
                    ->only(['create', 'store', 'edit' , 'update', 'destroy']);

                Route::put('general-notifications/{notification}', [GeneralNotificationController::class, 'update'])
                    ->name('general-notifications.update');

                Route::patch('general-notifications/{notification}', [GeneralNotificationController::class, 'patch'])
                    ->name('general-notifications.patch');
            });
        });
    });
});

Route::group(['middleware' => config('fortify.middleware', ['web'])], function () {
    if (config('app.mode') === 'BRBA') {
        if (config('uzi.pilot.oidc_client.enabled')) {
            Route::get('/uzi-pilot-login', [\App\Http\Controllers\Auth\UziPilotAuthController::class, 'login'])
                ->middleware(['guest'])
                ->name('uzi-pilot.login');
        }

        Route::get('/uzi-login', [UziPasAuthController::class, 'index'])
            ->middleware(['guest'])
            ->name('uzi.login');

        Route::group(['domain' => env('UZI_DOMAIN')], function () {
            Route::get('/uzi/login', [UziPasAuthController::class, 'login'])
                ->middleware(['guest'])
                ->name('uzi.auth');
        });
    }

    Route::get('/password-reset', [UserController::class, 'getAdminPasswordForm'])
        ->middleware(['guest'])
        ->name('password.request');

    Route::post('/password-reset', [UserController::class, 'resetAdminPasswordFromRequest'])
        ->middleware(['guest'])
        ->name('password.request.post');
});
