<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Services\UziMax\OidcService;
use App\Services\UziMax\UziMaxLoginCallbackHandlerInterface;
use Exception;
use Illuminate\Http\RedirectResponse;
use Jumbojett\OpenIDConnectClient;
use Jumbojett\OpenIDConnectClientException;

class UziMaxController
{
    public function __construct(
        protected UziMaxLoginCallbackHandlerInterface $loginHandler,
    ) {
    }

    public function login(): RedirectResponse
    {
        $oidc = new OpenIDConnectClient(provider_url: config('uzi.issuer'));
        $oidc->setClientID(config('uzi.client_id'));
        $oidc->setCodeChallengeMethod('S256');
        $oidc->setRedirectURL(route('uzi-max.login'));

        // Redirect to login at max
        try {
            $oidc->authenticate();
        } catch (OpenIDConnectClientException $e) {
            // If the state correct, redirect back to login again.
            if ($e->getMessage() === 'Unable to determine state') {
                return redirect()->route('uzi.login');
            }

            report($e);
            abort(500, __('Something went wrong. Please refresh your page and try again.'));
        }

        // After login, this is executed
        // Currently we cannot use the $oidc->requestUserInfo() method because we use JWE

        // Get the access token
        $accessToken = $oidc->getAccessToken();

        // Custom OIDC service to request user info
        $oidcService = new OidcService(
            issuer: config('uzi.issuer'),
            decryptionKey: config('uzi.decryption_key'),
        );

        // Get user information
        try {
            $userInfo = $oidcService->requestUserInfo($accessToken);
        } catch (Exception $e) {
            report($e);
            abort(500, __('Something went wrong. Please refresh your page and try again.'));
        }

        return $this->loginHandler->handleUziLogin($userInfo);
    }
}
