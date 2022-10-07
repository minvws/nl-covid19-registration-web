<?php

declare(strict_types=1);

namespace App\Providers;

use App\Services\VaccinationService;
use Illuminate\Support\ServiceProvider;
use MinVWS\Logging\Laravel\LogService;

class VaccinationServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        $this->app->singleton("vaccinations", function ($app) {
            return new VaccinationService($app->make(LogService::class));
        });
    }
}
