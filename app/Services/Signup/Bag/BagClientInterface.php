<?php

declare(strict_types=1);

namespace App\Services\Signup\Bag;

interface BagClientInterface
{
    public function query(string $term): ?array;
}
