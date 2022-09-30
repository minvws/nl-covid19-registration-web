<?php

declare(strict_types=1);

namespace App\Providers;

use App\Services\Signup\Kvk\KvkClient;
use App\Services\Signup\Kvk\KvkClientInterface;
use App\Services\Signup\Kvk\KvkClientMock;
use GuzzleHttp\Client;
use Illuminate\Support\ServiceProvider;

class KvkServiceProvider extends ServiceProvider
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
    public function boot(): void
    {
        $this->app->singleton(KvkClientInterface::class, function () {
            if (config('kvk.mock') === true) {
                return new KvkClientMock();
            }

            $options = [
                'base_uri' => config('kvk.endpoint'),
                'headers' => [
                    'apikey' => config('kvk.apikey'),
                ],
                'verify' => config('kvk.cert'),
            ];

            return new KvkClient(new Client($options));
        });
    }
}
