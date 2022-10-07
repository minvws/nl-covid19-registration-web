<?php

declare(strict_types=1);

namespace App\Providers;

use App\Services\DossierService;
use App\Services\VaccinationService;
use Illuminate\Support\ServiceProvider;

class DossierServiceProvider extends ServiceProvider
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
        $this->app->singleton("dossiers", function ($app) {
            return new DossierService($app->make(VaccinationService::class));
        });
    }
}
