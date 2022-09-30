<?php

declare(strict_types=1);

namespace App\Services\Signup\Bag;

/**
 * Class BagService
 * @package App\Services\Signup\Bag
 * @author jthijssen@noxlogic.nl
 */
class BagService
{
    /**
     * BagService constructor.
     *
     * @param BagClientInterface $client
     */
    public function __construct(
        protected BagClientInterface $client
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
        return $this->client->query($term);
    }

    /**
     * Query and get the first result. Returns empty string on error
     *
     * @param string $term
     * @return null|array
     */
    public function queryFirst(string $term): ?array
    {
        $result = $this->query($term);
        if ($result === null) {
            return null;
        }

        return $result['_embedded']['zoekresultaten'][0] ?? null;
    }
}
