<?php

declare(strict_types=1);

use App\Http\Controllers\InspectionRequestController;

Route::resource(
    'inspection-requests',
    InspectionRequestController::class
)->only([
    'create',
    'store',
    'index',
    'view'
])->middleware('feature-flag');

Route::get(
    'inspection-requests/view/{uuid}',
    [InspectionRequestController::class, 'view']
)
    ->name('inspection-requests.view');

Route::get(
    'inspection-requests/fetch/{uuid}',
    [InspectionRequestController::class, 'fetch']
)
    ->name('inspection-requests' . '.fetch');

Route::post(
    'inspection-requests/mark/{uuid}',
    [InspectionRequestController::class, 'markRead']
)
    ->name('inspection-requests.mark');
