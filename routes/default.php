<?php

declare(strict_types=1);

use App\Http\Controllers\AssetController;
use App\Http\Controllers\LanguageController;
use Illuminate\Support\Facades\Route;

Route::get('/privacyverklaring', function () {
    return view('privacy-' . strtolower(config('app.mode')));
})->name('privacy');

Route::get('/toegankelijkheid', function () {
    return view('accessibility');
})->name('accessibility');

Route::get('/kwetsbaarheid-melden', function () {
    return view('vulnerability-disclosure');
})->name('vulnerability-disclosure');

// Change the language of the page
Route::get('ChangeLanguage/{locale}', [LanguageController::class, 'changeLanguage'])->name('changelang');

// Assets
Route::get('/js/{file}', [AssetController::class, 'js'])->name('js')->where('file', '(.*)');
