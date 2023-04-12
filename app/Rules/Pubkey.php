<?php

declare(strict_types=1);

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

/**
 * Class Pubkey
 *
 * Validates the posted pubkey against the one used currently.
 *
 * @package App\Rules
 * @author annejan@noprotocol.nl
 */
class Pubkey implements Rule
{
    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value)
    {
        return $value === config('crypto.frontend_pubkey');
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return 'Cryptographic key has expired. Please re-enter data!';
    }
}
