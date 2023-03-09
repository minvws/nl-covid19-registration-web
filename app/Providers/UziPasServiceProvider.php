<?php

declare(strict_types=1);

namespace App\Providers;

use App\Services\UziPasService;
use Illuminate\Support\ServiceProvider;
use MinVWS\PUZI\Laravel\CaParser;
use MinVWS\PUZI\UziReader;
use MinVWS\PUZI\UziValidator;

class UziPasServiceProvider extends ServiceProvider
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
        $this->app->singleton(UziPasService::class, function () {
            $reader = new UziReader();
            $validator = new UziValidator(
                $reader,
                config("uzi.strict_ca_check", true),
                config('uzi.allowed_types', []),
                config('uzi.allowed_roles', []),
                CaParser::getCertsFromFile(config("uzi.ca_certs_path")),
            );

            return new UziPasService($reader, $validator, config('uzi.admin_roles', []));
        });
    }
}
