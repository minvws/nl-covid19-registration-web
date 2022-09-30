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
     * @return null|array
     */
    public function query(string $kvkNumber): ?array
    {
        return $this->kvkClient->query($kvkNumber);
    }

    /**
     * Query and get the first result. Returns empty string on error
     *
     * @param string $kvkNumber
     * @return array|null
     */
    public function queryMainBranch(string $kvkNumber): ?array
    {
        $result = $this->kvkClient->query($kvkNumber);
        if ($result === null) {
            return null;
        }

        $mainBranchIndex = 0;
        foreach ($result['resultaten'] as $idx => $entry) {
            if ($entry['type'] === "hoofdvestiging") {
                $mainBranchIndex = $idx;
            }
        }

        return $result['resultaten'][$mainBranchIndex] ?? null;
    }
}
