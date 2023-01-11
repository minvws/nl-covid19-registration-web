<?php

declare(strict_types=1);

namespace App\Services\Signup\Kvk;

use GuzzleHttp\ClientInterface;
use GuzzleHttp\Exception\GuzzleException;

class KvkClient implements KvkClientInterface
{
    public function __construct(
        protected ClientInterface $client
    ) {
    }

    /**
     * Query the KVK register for the given kvk number.
     *
     * @param string $kvkNumber
     * @return null|array
     */
    public function query(string $kvkNumber): ?array
    {
        try {
            $result = $this->client->request('GET', '', [
                'timeout' => 10,
                'query' => [
                    'kvkNummer' => $kvkNumber
                ],
            ]);
        } catch (GuzzleException $e) {
            return null;
        }

        if ($result->getStatusCode() !== 200) {
            return null;
        }

        $res = json_decode((string)$result->getBody(), true);

        $mainBranch = null;
        foreach ($res['resultaten'] as $result) {
            if ($result['kvkNummer'] === $kvkNumber && $result['type'] === 'hoofdvestiging') {
                $mainBranch = $result;
            }
        }

        if (!$mainBranch) {
            return null;
        }

        foreach ($mainBranch['links'] as $link) {
            if ($link['rel'] === 'basisprofiel') {
                return $this->getProfile($link['href']);
            }
        }

        return null;
    }

    protected function getProfile(mixed $href): ?array
    {
        try {
            $result = $this->client->request('GET', $href, [
                'timeout' => 10,
            ]);
        } catch (GuzzleException $e) {
            return null;
        }

        if ($result->getStatusCode() !== 200) {
            return null;
        }

        return json_decode((string)$result->getBody(), true);
    }
}
