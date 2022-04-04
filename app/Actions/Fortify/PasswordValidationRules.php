<?php

declare(strict_types=1);

namespace App\Actions\Fortify;

trait PasswordValidationRules
{
    /**
     * Get the validation rules used to validate passwords.
     *
     * @return array
     */
    protected function passwordRules()
    {
        return [ 'required', 'string', 'min:14', 'commonlist', 'not_numeric', 'similarity', 'confirmed' ];
    }
}
