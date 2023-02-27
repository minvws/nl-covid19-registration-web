<?php

declare(strict_types=1);

namespace App\Services\Signup\Kvk;

class KvkClientMock implements KvkClientInterface
{
    protected array $testData = [
        'pagina' => 1,
        'aantal' => 10,
        'totaal' => 7,
        'resultaten' => [
            [
                'kvkNummer' => '12345',
                'vestigingsnummer' => '12345',
                'handelsnaam' => 'Testnaam',
                'straatnaam' => 'Teststraat',
                'plaats' => 'Teststad',
                'type' => 'hoofdvestiging',
                'links' => [
                    [
                        'rel' => 'basisprofiel',
                        'href' => 'https://api.kvk.nl/test/api/v1/basisprofielen/12345',
                    ],
                    [
                        'rel' => 'vestigingsprofiel',
                        'href' => 'https://api.kvk.nl/test/api/v1/vestigingsprofielen/12345',
                    ],
                ],
            ],
            [
                'kvkNummer' => '123456',
                'vestigingsnummer' => '123456',
                'handelsnaam' => 'Testnaam2',
                'straatnaam' => 'Testestraat2',
                'plaats' => 'Teststad',
                'type' => 'hoofdvestiging',
                'links' => [
                    [
                        'rel' => 'basisprofiel',
                        'href' => 'https://api.kvk.nl/test/api/v1/basisprofielen/123456',
                    ],
                    [
                        'rel' => 'vestigingsprofiel',
                        'href' => 'https://api.kvk.nl/test/api/v1/vestigingsprofielen/123456',
                    ],
                ],
            ],
        ],
    ];

    /**
     * Query the KVK register for the given kvk number.
     *
     * @param string $kvkNumber
     * @param bool $includeBranches
     *
     * @return null|array
     */
    public function getProfile(string $kvkNumber, bool $includeBranches = false): ?array
    {
        return $this->testData;
    }
}
