<?php

declare(strict_types=1);

namespace App\Services;

use App\Services\UziPilot\OpenIDConnectClient;

class OidcFactory
{
    public static function create(array $scopes = [], string $route = null): OpenIDConnectClient
    {
        $oidc = new OpenIDConnectClient(provider_url: config('uzi.pilot.oidc_client.issuer'));
        $oidc->setClientID(config('uzi.pilot.oidc_client.id'));
        $oidc->setCodeChallengeMethod('S256');
        $oidc->setRedirectURL($route ?? route('uzi-pilot.login'));

        $oidc->addScope($scopes);
        return $oidc;
    }

    public static function isHealthy(OpenIDConnectClient $service = null): bool
    {
        try {
            if (!$service) {
                $service = self::create();
            }
            $service->getWellKnownIssuer();
        } catch (\Throwable $exception) {
            return false;
        }

        return true;
    }
}
