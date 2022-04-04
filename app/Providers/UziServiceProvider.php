<?php

declare(strict_types=1);

namespace App\Providers;

use App\Services\UziService;
use Illuminate\Support\ServiceProvider;
use MinVWS\PUZI\UziReader;
use MinVWS\PUZI\UziValidator;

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
            $reader = new UziReader();
            $validator = new UziValidator(
                config("uzi.strict_ca_check", true),
                config('uzi.allowed_types', []),
                config('uzi.allowed_roles', []),
            );

            return new UziService($reader, $validator);
        });
    }
}
