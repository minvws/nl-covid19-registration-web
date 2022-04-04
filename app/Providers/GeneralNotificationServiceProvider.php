<?php

declare(strict_types=1);

namespace App\Providers;

use App\Services\GeneralNotificationService;
use Illuminate\Support\ServiceProvider;

class GeneralNotificationServiceProvider extends ServiceProvider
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
        $this->app->singleton("general-notifications", function ($app) {
            return new GeneralNotificationService();
        });
    }
}
