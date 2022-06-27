<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Services\UziPilot\UziPilotRequestUserInfoInterface;
use App\Services\UziPilot\UziPilotLoginCallbackHandlerInterface;
use Exception;
use Illuminate\Http\RedirectResponse;
use Jumbojett\OpenIDConnectClient;
use Jumbojett\OpenIDConnectClientException;

class UziPilotAuthController
{
    public function __construct(
        protected UziPilotLoginCallbackHandlerInterface $loginHandler,
        protected UziPilotRequestUserInfoInterface $userInfoRequestService,
    ) {
    }

    public function login(): RedirectResponse
    {
        $oidc = new OpenIDConnectClient(provider_url: config('uzi.pilot.oidc_client.issuer'));
        $oidc->setClientID(config('uzi.pilot.oidc_client.id'));
        $oidc->setCodeChallengeMethod('S256');
        $oidc->setRedirectURL(route('uzi-pilot.login'));

        // Redirect to login at uzi pilot
        try {
            $oidc->authenticate();
        } catch (OpenIDConnectClientException $e) {
            // If the state correct, redirect back to login again.
            if ($e->getMessage() === 'Unable to determine state') {
                return redirect()->route('login');
            }

            report($e);
            abort(500, __('Something went wrong. Please refresh your page and try again.'));
        }

        // After login, this is executed
        // Currently we cannot use the $oidc->requestUserInfo() method because we use JWE

        // Get the access token
        $accessToken = $oidc->getAccessToken();

        // Get user information
        try {
            $userInfo = $this->userInfoRequestService->requestUserInfo($accessToken);
        } catch (Exception $e) {
            report($e);
            abort(500, __('Something went wrong. Please refresh your page and try again.'));
        }

        return $this->loginHandler->handleUziLogin($userInfo);
    }
}
