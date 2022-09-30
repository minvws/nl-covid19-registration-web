<?php

declare(strict_types=1);

namespace App\Services\Signup\Bag;

use GuzzleHttp\ClientInterface;
use GuzzleHttp\Exception\GuzzleException;

class BagClient implements BagClientInterface
{
    public function __construct(
        protected ClientInterface $client
    ) {
    }
    /**
     * Query the BAG register for the given term.
     *
     * @param string $term
     * @return null|array
     */
    public function query(string $term): ?array
    {
        try {
            $result = $this->client->request('GET', 'adressen/zoek', [
                'timeout' => 10,
                'query' => [
                    'zoek' => $term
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
