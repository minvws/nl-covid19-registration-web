<?php

declare(strict_types=1);

namespace App\Services\BsnLookup;

use App\Http\Requests\LookupBsnRequest;

interface BsnLookupInterface
{
    public function lookup(LookupBsnRequest $request): array|false;
}
