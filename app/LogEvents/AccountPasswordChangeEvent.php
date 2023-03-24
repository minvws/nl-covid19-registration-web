<?php

declare(strict_types=1);

namespace App\LogEvents;

use MinVWS\Logging\Laravel\Events\Logging\GeneralLogEvent;

class AccountPasswordChangeEvent extends GeneralLogEvent
{
    public const EVENT_CODE = '093002';
    public const EVENT_KEY = 'password_change';
}
