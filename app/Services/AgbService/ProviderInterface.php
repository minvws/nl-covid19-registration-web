<?php

declare(strict_types=1);

namespace App\Services\AgbService;

interface ProviderInterface
{
    public function fetch(string $code): ?Result;
}
