<?php

declare(strict_types=1);

namespace App\LogEvents;

use MinVWS\Logging\Laravel\Events\Logging\GeneralLogEvent;

class AccountRequestEvent extends GeneralLogEvent
{
    public const EVENT_CODE = '095521';
    public const EVENT_KEY = 'account_request';
}
