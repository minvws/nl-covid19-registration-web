<?php

declare(strict_types=1);

namespace App\LogEvents;

use MinVWS\Logging\Laravel\Events\Logging\GeneralLogEvent;

class UziWhitelistCreateLogEvent extends GeneralLogEvent
{
    public const EVENT_CODE = '095101';
    public const EVENT_KEY = 'uzi_whitelist_create';
}
