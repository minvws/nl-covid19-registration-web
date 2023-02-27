<?php

declare(strict_types=1);

namespace App\Services\Signup\Kvk;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;

class KvkClient implements KvkClientInterface
{
    public function __construct(
        protected Client $client
    ) {
    }

    public function getProfile(string $kvkNumber, bool $includeBranches = false): ?array
    {
        try {
            $response = $this->client->get('basisprofielen/' . $kvkNumber, [
                'http_errors' => false
            ]);
        } catch (GuzzleException $e) {
            return null;
        }

        if ($response->getStatusCode() != 200) {
            return null;
        }

        $profile = json_decode($response->getBody()->getContents(), true);

        if ($includeBranches) {
            $profile['branches'] = $this->getBranches($kvkNumber);
        }

        return $profile;
    }

    /**
     * @param string $kvkNumber
     *
     * @return array|null
     * @throws \JsonException
     */
    public function getBranches(string $kvkNumber): ?array
    {
        try {
            $response = $this->client->get('basisprofielen/' . $kvkNumber . '/vestigingen', [
                'timeout' => 10,
                'http_errors' => false,
            ]);
        } catch (GuzzleException $e) {
            return null;
        }

        if ($response->getStatusCode() !== 200) {
            return null;
        }

        return json_decode($response->getBody()->getContents(), true);
    }
}
