<?php

declare(strict_types=1);

namespace App\Models\Traits;

use Ramsey\Uuid\Uuid;

/**
 * Trait HasUuid
 * @package App\Models\Traits
 * @author Pauline Vos <info@pauline-vos.nl>
 */
trait HasUuid
{
    protected function initializeHasUuid(): void
    {
        $this->id = Uuid::uuid4()->toString();
    }
}
