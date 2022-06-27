<?php

declare(strict_types=1);

namespace App\Services\UziPilot;

interface UziPilotRequestUserInfoInterface
{
    public function requestUserInfo(string $accessToken): UziPilotResponse;
}
