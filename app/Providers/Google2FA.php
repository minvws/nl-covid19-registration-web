<?php

namespace App\Providers;

use PragmaRX\Google2FA\Support\Constants;

/**
 * Class Google2F
 *
 * @package App\Providers
 */
class Google2FA extends \PragmaRX\Google2FA\Google2FA
{
    /**
     * Algorithm.
     *
     * @var string
     */
    protected $algorithm = Constants::SHA256;
}
