<?php

declare(strict_types=1);

use App\Http\Controllers\AssetController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\UziPasAuthController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UziWhitelistController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/login');
});

Route::middleware(['auth', 'verified', '2fa', 'active'])->group(function () {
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
        });
    });
});

Route::group(['middleware' => config('fortify.middleware', ['web'])], function () {
    if (config('app.mode') === 'BRBA') {
        Route::get('/uzi-login', [UziPasAuthController::class, 'index'])
            ->middleware(['guest'])
            ->name('uzi.login');

        Route::group(['domain' => env('UZI_DOMAIN')], function () {
            Route::get('/uzi/login', [UziPasAuthController::class, 'login'])
                ->middleware(['guest'])
                ->name('uzi.auth');
        });
    }

    Route::group(['middleware' => ['guest']], function () {
        Route::get('/password-reset', [ForgotPasswordController::class, 'getForgotPasswordForm'])
            ->name('password.request');

        Route::post('/password-reset', [ForgotPasswordController::class, 'forgotPasswordFormRequest'])
            ->name('password.request.post');

        Route::get('/password-reset/{token}', [ForgotPasswordController::class, 'getPasswordResetForm'])
            ->name('password.request.token');

        Route::post('/password-reset/{token}', [ForgotPasswordController::class, 'resetPasswordByToken'])
            ->name('password.request.token.post');
    });
});
