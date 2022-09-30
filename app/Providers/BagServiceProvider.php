<?php

declare(strict_types=1);

namespace App\Providers;

use App\Services\Signup\Bag\BagClient;
use App\Services\Signup\Bag\BagClientInterface;
use App\Services\Signup\Bag\BagClientMock;
use GuzzleHttp\Client;
use Illuminate\Support\ServiceProvider;

class BagServiceProvider extends ServiceProvider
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
        $this->app->singleton(BagClientInterface::class, function () {
            if (config('bag.mock') === true) {
                return new BagClientMock();
            }

            return new BagClient(new Client([
                'base_uri' => config('bag.endpoint'),
                'headers' => [
                    'X-Api-Key' => config('bag.token'),
                ]
            ]));
        });
    }
}
