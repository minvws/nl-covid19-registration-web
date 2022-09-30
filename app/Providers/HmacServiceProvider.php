<?php

declare(strict_types=1);

namespace App\Providers;

use App\Services\Signup\HmacService;
use Illuminate\Support\ServiceProvider;

class HmacServiceProvider extends ServiceProvider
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
        $this->app->singleton(HmacService::class, function () {
            return new HmacService(config('app.key'));
        });
    }
}
