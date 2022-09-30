<?php

declare(strict_types=1);

namespace App\Services\Signup\Bag;

class BagClientMock implements BagClientInterface
{
    // phpcs:disable
    protected array $testData = [
        "_links" => [
            "self" => [
                "href" => "https://api.bag.acceptatie.kadaster.nl/lvbag/individuelebevragingen/v2/adressen/zoek?zoek=2511VX%205"
            ]
        ],
        "_embedded" => [
            "zoekresultaten" => [
                [
                    "omschrijving" => "Parnassusplein 5, 2511VX 's-Gravenhage",
                    "identificatie" => "adr-a8d7cbcf97b36bd5c8ef7a48fd47cc19",
                    "_links" => [
                        "adres" => [
                            "href" => "https://api.bag.acceptatie.kadaster.nl/lvbag/individuelebevragingen/v2/adressen?zoekresultaatIdentificatie=adr-a8d7cbcf97b36bd5c8ef7a48fd47cc19"
                        ]
                    ]
                ]
            ]
        ]
    ];
    // phpcs:enable

    /**
     * Query the BAG register for the given term.
     *
     * @param string $term
     * @return null|array
     */
    public function query(string $term): ?array
    {
        return $this->testData;
    }
}
