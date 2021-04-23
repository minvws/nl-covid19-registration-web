<?php

declare(strict_types=1);

namespace App\Services\FeatureFlagging;

interface FeatureFlaggingServiceInterface
{
    public function isEnabled(string $feature): bool;
}
