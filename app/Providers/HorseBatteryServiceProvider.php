<?php

namespace App\Providers;

use App\Services\HorseBatteryService;
use Illuminate\Support\ServiceProvider;

class HorseBatteryServiceProvider extends ServiceProvider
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
        $this->app->singleton(HorseBatteryService::class, function () {
            return new HorseBatteryService(resource_path('lang/' . config('app.locale') . '/wordlist.txt'));
        });
    }
}
