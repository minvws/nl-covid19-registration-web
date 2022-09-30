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
        return is_array($res) ? $res : null;
    }
}
