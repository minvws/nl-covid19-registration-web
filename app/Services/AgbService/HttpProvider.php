<?php

declare(strict_types=1);

namespace App\Services\AgbService;

use GuzzleHttp\Client;

class HttpProvider implements ProviderInterface
{
    protected Client $client;

    public function __construct(Client $client)
    {
        $this->client = $client;
    }

    public function fetch(string $code): ?Result
    {
        $result = $this->retrieveFromApi("/v2/ondernemingen/{$code}", Result::TYPE_COMPANY);
        if ($result) {
            return $result;
        }

        $result = $this->retrieveFromApi("/v2/vestigingen/{$code}", Result::TYPE_BRANCH);
        if ($result) {
            return $result;
        }

        $result = $this->retrieveFromApi("/v2/zorgverleners/{$code}", Result::TYPE_CARETAKER);
        if ($result) {
            return $result;
        }

        return null;
    }

    protected function retrieveFromApi(string $url, string $type): ?Result
    {
        $response = $this->client->get($url);
        if ($response->getStatusCode() !== 200) {
            return null;
        }

        $data = json_decode($response->getBody()->getContents(), true);
        if (! $data) {
            return null;
        }

        return new Result(
            $data['AGBCode'] ?? '',
            $type,
            $data,
            $data['Einde'] === null,
        );
    }
}
