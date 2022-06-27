<?php

declare(strict_types=1);

namespace App\Services\UziPilot;

use Illuminate\Http\RedirectResponse;

interface UziPilotLoginCallbackHandlerInterface
{
    public function handleUziLogin(UziPilotResponse $uziPilotResponse): RedirectResponse;
}
