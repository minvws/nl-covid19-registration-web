<?php

declare(strict_types=1);

namespace Tests\Feature\Http\Controllers\Api;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\Feature\TestCase;

abstract class LoginStatsControllerTestCase extends TestCase
{
    use RefreshDatabase;

    protected bool $statsEnabled = false;
    protected bool $uziPilotStatsEnabled = false;
    protected bool $uziPilotStatsAuthEnabled = false;
    protected string $uziPilotStatsAuthUser = '';
    protected string $uziPilotStatsAuthPassword = '';

    protected function setUp(): void
    {
        parent::setUp();

        $this->setLoginStatsConfig();
        $this->loadApiRoutes();
    }

    protected function loadApiRoutes(): void
    {
        Route::prefix('api')
            ->name('api.')
            ->middleware('api')
            ->group(base_path('routes/api.php'));

        Route::getRoutes()->refreshNameLookups();
        Route::getRoutes()->refreshActionLookups();
    }

    protected function setLoginStatsConfig(): void
    {
        config()->set('login-stats.enabled', $this->statsEnabled);
        config()->set('login-stats.uzipilot_enabled', $this->uziPilotStatsEnabled);
        config()->set('login-stats.uzipilot_auth.user', $this->uziPilotStatsAuthUser);
        config()->set('login-stats.uzipilot_auth.password', $this->uziPilotStatsAuthPassword);
    }
}
