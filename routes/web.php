<?php

declare(strict_types=1);

use App\Http\Controllers\AssetController;
use App\Http\Controllers\AuditTrailRequestController;
use App\Http\Controllers\Auth\UziPasAuthController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\DossierController;
use App\Http\Controllers\GeneralNotificationController;
use App\Http\Controllers\InspectionRequestController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UziWhitelistController;
use App\Http\Controllers\VaccinationController;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use Laravel\Fortify\Http\Controllers\AuthenticatedSessionController;
use Laravel\Fortify\Http\Controllers\ConfirmablePasswordController;
use Laravel\Fortify\Http\Controllers\ConfirmedPasswordStatusController;
use Laravel\Fortify\Http\Controllers\PasswordController;
use Laravel\Fortify\Http\Controllers\ProfileInformationController;
use Laravel\Fortify\Http\Controllers\TwoFactorAuthenticatedSessionController;

Route::get('/', function () {
    return redirect('/' . config('routes.login'));
});

Route::get('/privacyverklaring', function () {
    // @phpstan-ignore-next-line
    return view('privacy-' . strtolower(config('app.mode')));
})->name('privacy');

// Change the language of the page
Route::get('ChangeLanguage/{locale}', [LanguageController::class, 'changeLanguage'])->name('changelang');

Route::middleware(['auth:sanctum', 'verified', '2fa', 'active'])->group(function () {
    Route::get('/js/{file}', [AssetController::class, 'js'])->name('js');
    Route::get('/pdf/{file}', [AssetController::class, 'pdf'])->name('pdf');

    Route::middleware(['password.chosen'])->group(function () {
        // Home page
        Route::get('/home', function () {
            return view('home');
        })->name('home');

        Route::resource(config('routes.vaccinations'), VaccinationController::class)->only([
            'create',
            'store'
        ])->parameters([
            config('routes.vaccinations') => 'vaccination'
        ])->middleware('feature-flag');

        Route::get('/' . config('routes.vaccinations') . "/import", [
            VaccinationController::class,
            'getImport'
        ])->name('vaccinations.import');

        Route::post('/' . config('routes.vaccinations') . "/import", [
            VaccinationController::class,
            'import'
        ])->name("vaccinations.import");

        Route::post('/' . config('routes.vaccinations') . "/validate", [
            VaccinationController::class,
            'validateVaccinations'
        ])->name("vaccinations.validate");

        Route::post('/' . config('routes.vaccinations') . "/dossier", [
            VaccinationController::class,
            'storeDossierVaccination'
        ])->name("vaccinations.dossier.store");

        Route::resource(config('routes.dossier'), DossierController::class)->only([
            'create',
            'store',
        ])->parameters([
            config('routes.dossier') => 'dossier'
        ])->middleware('feature-flag');

        Route::get('/' . config('routes.dossier') . "/import", [
            DossierController::class,
            'getImport'
        ])->name('dossier.import');

        Route::post('/' . config('routes.dossier') . "/import", [
            DossierController::class,
            'import'
        ])->name("dossier.import");

        Route::post('/' . config('routes.dossier') . '/lookup', [
            DossierController::class,
            'lookup'
        ])->name(config('routes.dossier') . ".lookup");

        Route::post('/' . config('routes.notifications') . '/markResolved', [
            NotificationController::class,
            'markResolved'
        ])->name(config('routes.notifications') . ".markResolved");

        Route::resource(config('routes.notifications'), NotificationController::class)->only([
            'index',
            'store',
        ])->parameters([
            config('routes.notifications') => 'notification'
        ]);
        Route::get('/' . config('routes.notifications') . '/poll', [NotificationController::class, 'poll'])
            ->name('notifications.poll');

        Route::get('/' . config('routes.notifications') . '/fetch', [NotificationController::class, 'fetch'])
        ->name('notifications.fetch');

        Route::post('/general-notifications/markRead', [
            GeneralNotificationController::class,
            'markRead'
        ])->name("general-notifications.markRead");

        Route::get('/documentatie', [DocumentController::class, 'index'])->name('documents.index');

        Route::post('/' . config('routes.users') . ".close-account", [UserController::class, 'closeAccount'])
        ->name(config('routes.users') . ".close-account");
    });

    Route::middleware(['admin', 'password.chosen'])->group(function () {
        Route::post('/' . config('routes.users') . ".toggle-active/{user}", [UserController::class, 'toggleActive'])
            ->name(config('routes.users') . ".toggle-active");
        Route::post('/' . config('routes.users') . ".reset-pass/{user}", [UserController::class, 'resetPassword'])
            ->name(config('routes.users') . ".reset-pass");
        Route::post('/' . config('routes.users') . ".reset-2fa/{user}", [UserController::class, 'reset2FA'])
            ->name(config('routes.users') . ".reset-2fa");
        Route::post('/' . config('routes.users') . ".delete-session/{user}", [UserController::class, 'deleteSession'])
            ->name(config('routes.users') . ".delete-session");
        Route::post('/' . config('routes.users') . ".regenerate/{user}", [UserController::class, 'regenerate'])
            ->name(config('routes.users') . ".regenerate");
        Route::get('/' . config('routes.users') . ".{user}/edit", [UserController::class, 'edit'])
            ->name(config('routes.users') . ".edit");
        Route::match(['get', 'post'], '/' . config('routes.users') . "/create", [UserController::class, 'create'])
            ->name(config('routes.users') . ".create");
        Route::resource(config('routes.users'), UserController::class)->only([
            'store',
            'edit',
            'update',
        ])->parameters([
            config('routes.users') => 'user'
        ]);
        Route::resource('uzi-whitelist', UziWhitelistController::class)->only([
            'create',
            'store',
        ]);
        Route::post('/uzi-whitelist.toggle-active/{uziWhitelist}', [UziWhitelistController::class, 'toggleActive'])
            ->name('uzi-whitelist.toggle-active');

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

    Route::middleware(['auditor', 'password.chosen'])->group(function () {

        Route::resource(
            config('routes.' . InspectionRequestController::INSPECTION_REQUESTS),
            InspectionRequestController::class
        )->only([
            'create',
            'store',
            'index',
            'view'
        ])->middleware('feature-flag');

        Route::get(
            config('routes.' . InspectionRequestController::INSPECTION_REQUESTS) . "/view/{uuid}",
            [InspectionRequestController::class, 'view']
        )
            ->name(config('routes.' . InspectionRequestController::INSPECTION_REQUESTS) . ".view");

        Route::get(
            config('routes.' . InspectionRequestController::INSPECTION_REQUESTS) . "/fetch/{uuid}",
            [InspectionRequestController::class, 'fetch']
        )
            ->name(config('routes.' . InspectionRequestController::INSPECTION_REQUESTS) . ".fetch");

        Route::post(
            config('routes.' . InspectionRequestController::INSPECTION_REQUESTS) . "/mark/{uuid}",
            [InspectionRequestController::class, 'markRead']
        )
            ->name(config('routes.' . InspectionRequestController::INSPECTION_REQUESTS) . ".mark");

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
            ->name("audit-trail-request.create-person-request");

        Route::get(
            '/audit-trail-request/create-registrant-request',
            [AuditTrailRequestController::class, 'createRegistrantRequest']
        )
            ->name("audit-trail-request.create-registrant-request");

        Route::post(
            '/audit-trail-request/store-registrant-request',
            [AuditTrailRequestController::class, 'storeRegistrantRequest']
        )
            ->name("audit-trail-request.store-registrant-request");

        Route::post(
            '/audit-trail-request/store-person-request',
            [AuditTrailRequestController::class, 'storePersonRequest']
        )
            ->name("audit-trail-request.store-person-request");

        Route::post(
            '/audit-trail-request/store-organisation-request',
            [AuditTrailRequestController::class, 'storeOrganisationRequest']
        )
            ->name("audit-trail-request.store-organisation-request");

        Route::post(
            '/audit-trail-request/mark-read/{uuid}',
            [AuditTrailRequestController::class, 'markRead']
        )
            ->name("audit-trail-request.markRead");

        Route::get(
            '/audit-trail-request/view/{uuid}',
            [AuditTrailRequestController::class, 'view']
        )
            ->name("audit-trail-request.view");

        Route::get(
            '/audit-trail-request/fetch/{uuid}',
            [AuditTrailRequestController::class, 'fetch']
        )
            ->name("audit-trail-request.fetch");

        Route::post(
            '/audit-trail-request/request-page',
            [AuditTrailRequestController::class, 'requestPage']
        )
            ->name("audit-trail-request.request-page");
    });
});

// Imported from Fortify
Route::group(['middleware' => config('fortify.middleware', ['web'])], function () {
    $enableViews = config('fortify.views', true);

    // Authentication...
    if ($enableViews) {
        Route::get('/' . config('routes.login'), [AuthenticatedSessionController::class, 'create'])
            ->middleware(['guest'])
            ->name('login');
    }

    if (config('uzi.pilot.oidc_client.enabled')) {
        Route::get('/uzi-pilot-login', [\App\Http\Controllers\Auth\UziPilotAuthController::class, 'login'])
            ->middleware(['guest'])
            ->name('uzi-pilot.login');
    }

    Route::get('/uzi-login', [UziPasAuthController::class, 'index'])
        ->middleware(['guest'])
        ->name('uzi.login');

    Route::get('/password-reset', [UserController::class, 'getAdminPasswordForm'])
        ->middleware(['guest'])
        ->name('password.request');

    Route::post('/password-reset', [UserController::class, 'resetAdminPasswordFromRequest'])
        ->middleware(['guest'])
        ->name('password.request.post');

    Route::group(['domain' => config('routes.uzi.domain')], function () {
        Route::get('/uzi/login', [UziPasAuthController::class, 'login'])
        ->middleware(['guest'])
        ->name('uzi.auth');
    });

    $limiter = config('fortify.limiters.login');

    Route::post('/' . config('routes.login'), [AuthenticatedSessionController::class, 'store'])
        ->middleware(array_filter([
            'guest',
            $limiter ? 'throttle:' . $limiter : null,
        ]));

    Route::post('/' . config('routes.logout'), [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');

    // Profile Information...
    if (Features::enabled(Features::updateProfileInformation())) {
        Route::put('/user/profile-information', [ProfileInformationController::class, 'update'])
            ->middleware(['auth'])
            ->name('user-profile-information.update');
    }

    // Passwords...
    if (Features::enabled(Features::updatePasswords())) {
        Route::put('/user/password', [PasswordController::class, 'update'])
            ->middleware(['auth'])
            ->name('user-password.update');
    }

    Route::post('/' . config('routes.users') . ".change-password", [UserController::class, 'changePassword'])
        ->name(config('routes.users') . ".change-password");

    // Password Confirmation...
    if ($enableViews) {
        Route::get('/user/confirm-password', [ConfirmablePasswordController::class, 'show'])
            ->middleware(['auth'])
            ->name('password.confirm');

        Route::get('/user/confirmed-password-status', [ConfirmedPasswordStatusController::class, 'show'])
            ->middleware(['auth'])
            ->name('password.confirmation');
    }

    Route::post('/user/confirm-password', [ConfirmablePasswordController::class, 'store'])
        ->middleware(['auth']);

    // Two Factor Authentication...
    if (Features::enabled(Features::twoFactorAuthentication())) {
        if ($enableViews) {
            Route::get('/two-factor-challenge', [TwoFactorAuthenticatedSessionController::class, 'create'])
                ->middleware(['guest'])
                ->name('two-factor.login');
        }

        Route::post('/two-factor-challenge', [TwoFactorAuthenticatedSessionController::class, 'store'])
            ->middleware(['guest']);
    }
});
