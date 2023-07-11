<?php

declare(strict_types=1);

namespace App\Services\AgbService;

/**
 * Always valid provider for when agb check is not enabled.
 */
class AlwaysValidProvider implements ProviderInterface
{
    public function fetch(string $code): Result
    {
        return new Result($code, Result::TYPE_BRANCH, [], true);
    }
}
