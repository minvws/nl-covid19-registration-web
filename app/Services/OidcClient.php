<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use Jose\Component\Checker\AlgorithmChecker;
use Jose\Component\Checker\AudienceChecker;
use Jose\Component\Checker\ClaimCheckerManager;
use Jose\Component\Checker\ExpirationTimeChecker;
use Jose\Component\Checker\HeaderCheckerManager;
use Jose\Component\Checker\NotBeforeChecker;
use Jose\Component\Core\AlgorithmManager;
use Jose\Component\Core\JWKSet;
use Jose\Component\Signature\Algorithm\RS256;
use Jose\Component\Signature\JWSLoader;
use Jose\Component\Signature\JWSTokenSupport;
use Jose\Component\Signature\JWSVerifier;
use Jose\Component\Signature\Serializer\CompactSerializer;
use Jose\Component\Signature\Serializer\JWSSerializerManager;
use JsonException;
use Jumbojett\OpenIDConnectClientException;
use MinVWS\OpenIDConnectLaravel\OpenIDConnectClient;

/**
 * Custom OIDC client to allow for customizing the userinfo request.
 */
class OidcClient extends OpenIDConnectClient
{
    /**
     * @param string|null $attribute optional
     * @return mixed
     * @throws RequestException
     * @throws JsonException
     * @throws OpenIDConnectClientException
     */
    public function requestUserInfo(string $attribute = null)
    {
        if (!config('oidc.route_configuration.enabled')) {
            throw new OpenIDConnectClientException('Oidc not enabled!');
        }

        $userInfoEndpoint = $this->openIDConfiguration?->userinfoEndpoint;
        if (!$userInfoEndpoint) {
            throw new OpenIDConnectClientException('No userinfo endpoint found in OpenID configuration');
        }

        $jweDecrypter = $this->jweDecrypter;
        if (!$jweDecrypter) {
            throw new OpenIDConnectClientException('No JWE decrypter found');
        }

        // Get userinfo
        $jweResponse = Http::withToken($this->accessToken)
            ->get($userInfoEndpoint . '?schema=openid')
            ->throw();

        // Userinfo response is JWE
        $jwe = $jweResponse->body();

        // Get auth method from header
        $authMethod = $jweResponse->header('Authentication-Method');

        // Decrypt jwe to jwt
        $jwt = $jweDecrypter->decrypt($jwe);

        // Load JWT and verify signature with JWK set
        $signature = 0;
        $jws = $this->getJwsLoader()->loadAndVerifyWithKeySet($jwt, $this->getJwkSet(), $signature);

        $jwsPayload = $jws->getPayload();
        if (!$jwsPayload) {
            throw new OpenIDConnectClientException('Userinfo payload is empty');
        }

        // Check claims
        $claimsArray = json_decode($jwsPayload, true);
        $this->getClaimsChecker()->check($claimsArray, ['iss', 'exp', 'aud']);

        // Userinfo
        $claims = json_decode($jwsPayload, false);
        $claims->auth_method = $authMethod;

        return $claims;
    }

    /**
     * @throws JsonException
     */
    protected function getJwkSet(): JWKSet
    {
        $jwksUri = $this->openIDConfiguration?->jwksUri;
        if (!$jwksUri) {
            throw new OpenIDConnectClientException('No jwks_uri found in OpenID configuration');
        }

        $response = Http::get($jwksUri)->body();

        return JWKSet::createFromJson($response);
    }

    protected function getJwsLoader(): JWSLoader
    {
        $headerCheckerManager = new HeaderCheckerManager(
            [
                new AlgorithmChecker(['RS256']),
            ],
            [
                new JWSTokenSupport(),
            ]
        );

        $jwsVerifier = new JWSVerifier(
            new AlgorithmManager([
                new RS256(),
            ])
        );

        return new JWSLoader(
            new JWSSerializerManager([
                new CompactSerializer(),
            ]),
            $jwsVerifier,
            $headerCheckerManager
        );
    }

    protected function getClaimsChecker(): ClaimCheckerManager
    {
        return new ClaimCheckerManager(
            [
                new NotBeforeChecker(),
                new ExpirationTimeChecker(),
                new AudienceChecker($this->getClientID()),
            ]
        );
    }
}
