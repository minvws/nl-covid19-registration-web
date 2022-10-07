<?php

declare(strict_types=1);

use App\Http\Controllers\GeneralNotificationController;
use App\Http\Controllers\NotificationController;

Route::post('/notifications/markResolved', [
    NotificationController::class,
    'markResolved'
])->name('notifications.markResolved');

Route::resource('notifications', NotificationController::class)->only([
    'index',
    'store',
])->parameters([
    'notifications' => 'notification'
]);
Route::get('/notifications/poll', [NotificationController::class, 'poll'])
    ->name('notifications.poll');

Route::get('/notifications/fetch', [NotificationController::class, 'fetch'])
->name('notifications.fetch');

Route::post('/general-notifications/markRead', [
    GeneralNotificationController::class,
    'markRead'
])->name('general-notifications.markRead');
