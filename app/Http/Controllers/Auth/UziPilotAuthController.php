<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Requests\UziPilotLoginRequest;
use App\Services\UziPilot\OpenIDConnectClient;
use App\Services\UziPilot\UziPilotRequestUserInfoInterface;
use App\Services\UziPilot\UziPilotLoginCallbackHandlerInterface;
use Exception;
use Illuminate\Http\RedirectResponse;
use Jumbojett\OpenIDConnectClientException;

class UziPilotAuthController
{
    public function __construct(
        protected UziPilotLoginCallbackHandlerInterface $loginHandler,
        protected UziPilotRequestUserInfoInterface $userInfoRequestService,
    ) {
    }

    public function login(UziPilotLoginRequest $request): RedirectResponse
    {
        $oidc = new OpenIDConnectClient(provider_url: config('uzi.pilot.oidc_client.issuer'));
        $oidc->setClientID(config('uzi.pilot.oidc_client.id'));
        $oidc->setCodeChallengeMethod('S256');
        $oidc->setRedirectURL(route('uzi-pilot.login'));

        if ($request->scope) {
            $oidc->addScope($request->scope);
        }

        // Redirect to login at uzi pilot
        try {
            $oidc->authenticate();
        } catch (OpenIDConnectClientException $e) {
            return $this->handleOpenIdClientException($e);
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

    public function handleOpenIdClientException(OpenIDConnectClientException $e): RedirectResponse
    {
        switch ($e->getMessage()) {
            // If authentication flow cancelled from uzi pilot
            // If authentication flow cancelled from chosen authentication provider
            case 'User authentication flow failed':
            case 'Error: login_cancelled':
                return redirect()
                    ->route('login')
                    ->with('error', __('Login cancelled'));
            // If the state incorrect, redirect back to login again.
            case 'Unable to determine state':
                return redirect()
                    ->route('login')
                    ->with('error', __('Something went wrong with logging in, please try again.'));
            default:
                report($e);
                abort(500, __('Something went wrong. Please refresh your page and try again.'));
        }
    }
}
