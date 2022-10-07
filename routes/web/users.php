<?php

declare(strict_types=1);

use App\Http\Controllers\UserController;

Route::post('/users.toggle-active/{user}', [UserController::class, 'toggleActive'])
    ->name('users.toggle-active');

Route::post('/users.reset-pass/{user}', [UserController::class, 'resetPassword'])
    ->name('users.reset-pass');

Route::post('/users.reset-2fa/{user}', [UserController::class, 'reset2FA'])
    ->name('users.reset-2fa');

Route::post('/users.delete-session/{user}', [UserController::class, 'deleteSession'])
    ->name('users.delete-session');

Route::post('/users.regenerate/{user}', [UserController::class, 'regenerate'])
    ->name('users.regenerate');

Route::get('/users.{user}/edit', [UserController::class, 'edit'])
    ->name('users.edit');

Route::match(['get', 'post'], '/users/create', [UserController::class, 'create'])
    ->name('users.create');

Route::resource('users', UserController::class)->only([
    'store',
    'edit',
    'update',
])->parameters([
    'users' => 'user'
]);
