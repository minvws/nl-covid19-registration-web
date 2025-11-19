<?php

declare(strict_types=1);

namespace App\LogEvents;

use MinVWS\AuditLogger\Events\Logging\GeneralLogEvent;

class UziWhitelistActiveLogEvent extends GeneralLogEvent
{
    public const EVENT_CODE = '095102';
    public const EVENT_KEY = 'uzi_whitelist_activate';
}
