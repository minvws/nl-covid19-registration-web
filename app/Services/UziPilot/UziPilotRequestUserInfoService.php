<?php

declare(strict_types=1);

namespace App\Services\UziPilot;

use Exception;
use Illuminate\Support\Facades\Http;
use Jose\Component\Core\JWKSet;
use Jose\Easy\Load;
use Jose\Easy\Validate;

class UziPilotRequestUserInfoService implements UziPilotRequestUserInfoInterface
{
    protected OpenIdConfiguration $openIdConfiguration;

    public function __construct(
        protected string $issuer,
        protected UziPilotJweDecryptInterface $jweDecryptService,
    ) {
        $this->openIdConfiguration = $this->getOpenIdConfiguration();
    }

    private function getOpenIdConfiguration(): OpenIdConfiguration
    {
        $response = Http::get($this->issuer . '/.well-known/openid-configuration');

        return new OpenIdConfiguration(
            version: $response->json('version'),
            tokenEndpointAuthMethodsSupported: $response->json('token_endpoint_auth_methods_supported'),
            claimsParameterSupported: $response->json('claims_parameter_supported'),
            requestParameterSupported: $response->json('request_parameter_supported'),
            requestUriParameterSupported: $response->json('request_uri_parameter_supported'),
            requireRequestUriRegistration: $response->json('require_request_uri_registration'),
            grantTypesSupported: $response->json('grant_types_supported'),
            frontchannelLogoutSupported: $response->json('frontchannel_logout_supported'),
            frontchannelLogoutSessionSupported: $response->json('frontchannel_logout_session_supported'),
            backchannelLogoutSupported: $response->json('backchannel_logout_supported'),
            backchannelLogoutSessionSupported: $response->json('backchannel_logout_session_supported'),
            issuer: $response->json('issuer'),
            authorizationEndpoint: $response->json('authorization_endpoint'),
            jwksUri: $response->json('jwks_uri'),
            tokenEndpoint: $response->json('token_endpoint'),
            scopesSupported: $response->json('scopes_supported'),
            responseTypesSupported: $response->json('response_types_supported'),
            responseModesSupported: $response->json('response_modes_supported'),
            subjectTypesSupported: $response->json('subject_types_supported'),
            idTokenSigningAlgValuesSupported: $response->json('id_token_signing_alg_values_supported'),
            userinfoEndpoint: $response->json('userinfo_endpoint'),
            codeChallengeMethodsSupported: $response->json('code_challenge_methods_supported')
        );
    }

    /**
     * @throws Exception
     */
    public function requestUserInfo(string $accessToken): UziPilotResponse
    {
        // Get user info endpoint
        $jwe = Http::withToken($accessToken)
            ->get($this->openIdConfiguration->userinfoEndpoint . '?schema=openid')
            ->throw()
            ->body();

        // Decrypt jwe to jwt
        $jwt = $this->jweDecryptService->decrypt($jwe);

        // Verify JWT
        /** @var Validate $jws */
        $jws = Load::jws($jwt)
            ->algs(['RS256'])
            ->exp()
            ->iss($this->issuer)
            ->keyset($this->getJwkSet());

        $jwt = $jws->run();

        return UziPilotResponse::getFromParameterBag($jwt->claims);
    }

    private function getJwkSet(): JWKSet
    {
        $response = Http::get($this->openIdConfiguration->jwksUri)->body();

        return JWKSet::createFromJson($response);
    }
}
