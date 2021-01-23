<?php

namespace App\Providers;

use App\Services\UziService;
use Illuminate\Support\ServiceProvider;

class UziServiceProvider extends ServiceProvider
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
        $this->app->singleton(UziService::class, function () {
            return new UziService(config("uzi.strict_ca_check", true));
        });
    }
}
