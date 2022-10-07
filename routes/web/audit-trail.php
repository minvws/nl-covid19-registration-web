<?php

declare(strict_types=1);

use App\Http\Controllers\AuditTrailRequestController;

Route::resource(
    'audit-trail-request',
    AuditTrailRequestController::class
)->only([
    'createPersonRequest',
    'createRegistrantRequest',
    'storePersonRequest',
    'storeRegistrantRequest',
    'index',
    'detail',
    'mark'
]);

Route::get(
    '/audit-trail-request/create-person-request',
    [AuditTrailRequestController::class, 'createPersonRequest']
)
    ->name('audit-trail-request.create-person-request');

Route::get(
    '/audit-trail-request/create-registrant-request',
    [AuditTrailRequestController::class, 'createRegistrantRequest']
)
    ->name('audit-trail-request.create-registrant-request');

Route::post(
    '/audit-trail-request/store-registrant-request',
    [AuditTrailRequestController::class, 'storeRegistrantRequest']
)
    ->name('audit-trail-request.store-registrant-request');

Route::post(
    '/audit-trail-request/store-person-request',
    [AuditTrailRequestController::class, 'storePersonRequest']
)
    ->name('audit-trail-request.store-person-request');

Route::post(
    '/audit-trail-request/store-organisation-request',
    [AuditTrailRequestController::class, 'storeOrganisationRequest']
)
    ->name('audit-trail-request.store-organisation-request');

Route::post(
    '/audit-trail-request/mark-read/{uuid}',
    [AuditTrailRequestController::class, 'markRead']
)
    ->name('audit-trail-request.markRead');

Route::get(
    '/audit-trail-request/view/{uuid}',
    [AuditTrailRequestController::class, 'view']
)
    ->name('audit-trail-request.view');

Route::get(
    '/audit-trail-request/fetch/{uuid}',
    [AuditTrailRequestController::class, 'fetch']
)
    ->name('audit-trail-request.fetch');

Route::post(
    '/audit-trail-request/request-page',
    [AuditTrailRequestController::class, 'requestPage']
)
    ->name('audit-trail-request.request-page');
