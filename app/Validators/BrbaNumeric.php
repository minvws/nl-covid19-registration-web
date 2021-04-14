<?php

namespace App\Validators;

use Illuminate\Contracts\Validation\Validator;

/**
 * Class BrbaNumeric
 *
 * @package App\Rules
 * @author jthijssen@noxlogic.nl
 */
class BrbaNumeric
{
    /**
     * @param mixed $field
     * @param mixed $value
     * @param mixed $param
     * @param Validator $validator
     * @return bool
     */
    public function check($field, $value, $param, Validator $validator)
    {
        if (preg_match('/^[0-9]+$/', $value)) {
            $msg = __('Password cannot be all numerical.');
            if (! is_string($msg)) {
                $msg = 'Password cannot be all numerical.';
            }

            $validator->errors()->add($field, $msg);
            return false;
        }

        return true;
    }
}
