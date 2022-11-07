<?php

declare(strict_types=1);

namespace App\Providers;

use App\Services\BsnLookup\Api;
use App\Services\BsnLookup\BsnLookupInterface;
use App\Services\BsnLookup\Mock;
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
        $this->app->singleton(BsnLookupInterface::class, function ($app) {
            if (config("app.zkvi_bsn_mock")) {
                return new Mock(
                    config("app.zkvi_bsn_mock_privkey"),
                    config('crypto.zkvi_pubkey_client')     // Note that in this case the pubkey_client should be
                );                                          // paired with the api.zkvi_bsn_mock_privkey
            }
            return new Api(
                host: config("app.zkvi_bsn_endpoint"),
                token: config("crypto.zkvi_bsn_token"),
                cert: config("crypto.zkvi_bsn_certificate"),
                key: config("crypto.zkvi_bsn_ssl"),
                ca: config("crypto.zkvi_bsn_ca")
            );
        });

        $this->app->singleton("dossiers", function ($app) {
            return new DossierService($app->make(VaccinationService::class));
        });
    }
}
