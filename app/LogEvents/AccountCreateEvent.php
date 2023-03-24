<?php

declare(strict_types=1);

namespace App\LogEvents;

use MinVWS\Logging\Laravel\Events\Logging\GeneralLogEvent;

class AccountCreateEvent extends GeneralLogEvent
{
    public const EVENT_CODE = '093001';
    public const EVENT_KEY = 'account_create';
}
