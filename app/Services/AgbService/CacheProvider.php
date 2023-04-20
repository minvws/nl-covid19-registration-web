<?php

declare(strict_types=1);

namespace App\Services\AgbService;

class CacheProvider implements ProviderInterface
{
    protected ProviderInterface $provider;
    protected array $cache = [];

    public function __construct(ProviderInterface $provider)
    {
        $this->provider = $provider;
    }

    public function fetch(string $code): ?Result
    {
        if (isset($this->cache[$code])) {
            return $this->cache[$code];
        }

        $result = $this->provider->fetch($code);
        $this->cache[$code] = $result;

        return $result;
    }
}
