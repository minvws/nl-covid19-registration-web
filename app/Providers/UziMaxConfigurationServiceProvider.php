<?php

declare(strict_types=1);

namespace App\Providers;

use App\Services\UziMax\UziMaxLoginCallbackHandler;
use App\Services\UziMax\UziMaxLoginCallbackHandlerInterface;
use Illuminate\Support\ServiceProvider;

class UziMaxConfigurationServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->app->singleton(UziMaxLoginCallbackHandlerInterface::class, UziMaxLoginCallbackHandler::class);
    }
}
