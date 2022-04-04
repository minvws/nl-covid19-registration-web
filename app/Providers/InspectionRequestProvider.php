<?php

declare(strict_types=1);

namespace App\Providers;

use App\Services\FeatureFlagging\FeatureFlaggingServiceInterface;
use App\Services\FeatureFlagging\PathFeatureFlaggingService;
use Illuminate\Support\ServiceProvider;

class InspectionRequestProvider extends ServiceProvider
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
        $this->app->bind(FeatureFlaggingServiceInterface::class, function ($app) {
            return new PathFeatureFlaggingService(config('feature-flag'));
        });
    }
}
