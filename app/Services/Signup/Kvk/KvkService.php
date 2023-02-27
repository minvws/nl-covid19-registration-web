<?php

declare(strict_types=1);

namespace App\Services\Signup\Kvk;

/**
 * Class KvkService
 * @package App\Services\Signup
 * @author jthijssen@noxlogic.nl
 */
class KvkService
{
    public function __construct(
        protected KvkClientInterface $kvkClient
    ) {
    }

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
        return $this->kvkClient->getProfile($kvkNumber, $includeBranches);
    }
}
