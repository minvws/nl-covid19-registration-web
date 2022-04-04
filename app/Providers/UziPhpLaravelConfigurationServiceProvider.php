<?php

declare(strict_types=1);

namespace App\Providers;

use App\Services\UziLoginCallbackHandler;
use Illuminate\Support\ServiceProvider;
use Minvws\UziPhpLaravel\Contracts\UziLoginCallbackHandlerInterface;

class UziPhpLaravelConfigurationServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->app->singleton(UziLoginCallbackHandlerInterface::class, UziLoginCallbackHandler::class);
    }
}
