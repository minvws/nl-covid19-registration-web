<?php

declare(strict_types=1);

namespace App\Services;

use App\Services\AgbService\ProviderInterface;
use App\Services\AgbService\Result;

class AgbService
{
    protected ProviderInterface $provider;

    public function __construct(ProviderInterface $provider)
    {
        $this->provider = $provider;
    }

    public function fetch(string $code): ?Result
    {
        return $this->provider->fetch($code);
    }
}
