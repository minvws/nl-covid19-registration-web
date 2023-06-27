<?php

declare(strict_types=1);

namespace App\Providers;

use App\Http\Responses\OidcLoginResponse;
use Illuminate\Support\ServiceProvider;
use MinVWS\OpenIDConnectLaravel\Http\Responses\LoginResponseInterface;

class OidcServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->app->bind(LoginResponseInterface::class, OidcLoginResponse::class);
    }
}
