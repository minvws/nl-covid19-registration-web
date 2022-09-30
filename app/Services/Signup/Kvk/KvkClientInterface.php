<?php

declare(strict_types=1);

namespace App\Services\Signup\Kvk;

interface KvkClientInterface
{
    public function query(string $kvkNumber): ?array;
}
