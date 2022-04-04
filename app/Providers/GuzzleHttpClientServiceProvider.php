<?php

declare(strict_types=1);

namespace App\Providers;

use GuzzleHttp\Client;
use Illuminate\Support\ServiceProvider;
use Psr\Http\Client\ClientInterface;

class GuzzleHttpClientServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->app->singleton(ClientInterface::class, function () {
            return new Client();
        });
    }
}
