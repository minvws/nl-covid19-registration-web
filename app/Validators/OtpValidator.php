<?php

declare(strict_types=1);

namespace App\Validators;

use App\Models\Otp as OtpModel;
use App\Services\Signup\HmacService;
use Illuminate\Contracts\Validation\Validator;

/**
 * Class OtpValidator
 *
 * Checks if the given value is found as password in the otp table
 *
 * @author jthijssen@noxlogic.nl
 */
class OtpValidator
{
    /** @var HmacService */
    protected $hmacService;

    /**
     * OtpValidator constructor.
     *
     * @param HmacService $hmacService
     */
    public function __construct(HmacService $hmacService)
    {
        $this->hmacService = $hmacService;
    }


    /**
     * Determine if the validation rule passes.
     *
     * @param mixed $field
     * @param mixed $value
     * @param mixed $param
     * @param Validator $validator
     * @return bool
     */
    public function checkOtp($field, $value, $param, Validator $validator)
    {
        foreach (OtpModel::all() as $otp) {
            if ($this->hmacService->verifyHmac($value, $otp->otp_hash)) {
                return true;
            }
        }

        $msg = __("Incorrect OTP code");
        if (!is_string($msg)) {
            // Keep phpstan happy as __ can return an array
            $msg = "Incorrect OTP code";
        }

        $validator->errors()->add($field, $msg);
        return false;
    }
}
