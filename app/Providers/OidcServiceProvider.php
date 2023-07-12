<?php

declare(strict_types=1);

namespace App\Providers;

use App\Http\Responses\OidcLoginResponseHandler;
use App\Services\OidcClient;
use App\Services\UziPilot\OidcExceptionHandler;
use Illuminate\Foundation\Application;
use Illuminate\Support\ServiceProvider;
use MinVWS\OpenIDConnectLaravel\Http\Responses\LoginResponseHandlerInterface;
use MinVWS\OpenIDConnectLaravel\OpenIDConfiguration\OpenIDConfigurationLoader;
use MinVWS\OpenIDConnectLaravel\OpenIDConnectClient;
use MinVWS\OpenIDConnectLaravel\Services\ExceptionHandlerInterface;
use MinVWS\OpenIDConnectLaravel\Services\JWE\JweDecryptInterface;

class OidcServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->app->bind(LoginResponseHandlerInterface::class, OidcLoginResponseHandler::class);
        $this->app->bind(ExceptionHandlerInterface::class, OidcExceptionHandler::class);

        // Bind custom OidcClient that overrides the requestUserInfo method
        // Can be removed when we have the login method in the userinfo response
        $this->app->singleton(OpenIDConnectClient::class, function (Application $app) {
            $oidc = new OidcClient(
                providerUrl: $app['config']->get('oidc.issuer'),
                jweDecrypter: $app->make(JweDecryptInterface::class),
                openIDConfiguration: $app->make(OpenIDConfigurationLoader::class)->getConfiguration(),
            );
            $oidc->setClientID($app['config']->get('oidc.client_id'));
            if (!empty($app['config']->get('oidc.client_secret'))) {
                $oidc->setClientSecret($app['config']->get('oidc.client_secret'));
            }
            $oidc->setCodeChallengeMethod($app['config']->get('oidc.code_challenge_method'));
            $oidc->setRedirectURL($app['url']->route('oidc.login'));

            $additionalScopes = $app['config']->get('oidc.additional_scopes');
            if (is_array($additionalScopes) && count($additionalScopes) > 0) {
                $oidc->addScope($additionalScopes);
            }

            if ($app['config']->get('oidc.tls_verify') !== true) {
                $oidc->setVerifyHost(false);
                $oidc->setVerifyPeer(false);
            }
            return $oidc;
        });
    }
}
