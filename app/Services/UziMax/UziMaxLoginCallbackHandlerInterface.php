<?php

declare(strict_types=1);

namespace App\Services\UziMax;

use Illuminate\Http\RedirectResponse;

interface UziMaxLoginCallbackHandlerInterface
{
    public function handleUziLogin(UziUser $uziUser): RedirectResponse;
}
