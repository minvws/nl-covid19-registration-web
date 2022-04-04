<?php

declare(strict_types=1);

namespace App\Providers;

use App\Services\SmimeService;
use Illuminate\Support\ServiceProvider;

class SmimeServiceProvider extends ServiceProvider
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
        $this->app->singleton(SmimeService::class, function () {
            return new SmimeService(config('crypto.certificates_recipients'));
        });
    }
}
