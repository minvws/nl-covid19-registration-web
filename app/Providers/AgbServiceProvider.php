<?php

declare(strict_types=1);

namespace App\Providers;

use App\Services\AgbService;
use App\Services\AgbService\AlwaysValidProvider;
use App\Services\AgbService\HttpProvider;
use App\Services\AgbService\MockProvider;
use GuzzleHttp\Client;
use Illuminate\Support\ServiceProvider;

class AgbServiceProvider extends ServiceProvider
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
        $this->app->singleton(AgbService::class, function () {
            if (config('agb.enabled', false) === false) {
                return new AgbService(new AlwaysValidProvider());
            }

            if (config('agb.mock_enabled', false) === true) {
                return new AgbService(new MockProvider());
            }

            $provider = new HttpProvider(new Client([
                'base_uri' => config('agb.http.endpoint'),
                'timeout' => config('agb.http.timeout', 60),
                'connect_timeout' => config('agb.http.connect_timeout', 30),
                'http_errors' => false,
                'cert' => config('agb.http.ssl_cert'),
                'ssl_key' => config('agb.http.ssl_key'),
                'headers' => [
                    'Authorization' => config('agb.http.authorization'),
                ]
            ]));

            return new AgbService(new AgbService\CacheProvider($provider));
        });
    }
}
