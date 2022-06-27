<?php

declare(strict_types=1);

namespace App\Providers;

use App\Services\UziPilot\UziPilotJweDecryptService;
use App\Services\UziPilot\UziPilotLoginCallbackHandler;
use App\Services\UziPilot\UziPilotLoginCallbackHandlerInterface;
use App\Services\UziPilot\UziPilotRequestUserInfoInterface;
use App\Services\UziPilot\UziPilotRequestUserInfoService;
use Illuminate\Support\ServiceProvider;

class UziPilotConfigurationServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        if (config('uzi.pilot.oidc_client.enabled')) {
            $this->app->singleton(UziPilotLoginCallbackHandlerInterface::class, UziPilotLoginCallbackHandler::class);
            $this->app->singleton(UziPilotRequestUserInfoInterface::class, function () {
                return new UziPilotRequestUserInfoService(
                    issuer: config('uzi.pilot.oidc_client.issuer'),
                    jweDecryptService: new UziPilotJweDecryptService(
                        decryptionKeyPath: config('uzi.pilot.oidc_client.decryption_key_path')
                    )
                );
            });
        }
    }
}
