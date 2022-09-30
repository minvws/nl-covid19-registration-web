<?php

declare(strict_types=1);

namespace App\Http\Requests\Signup;

use App\Rules\Base64;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Class PhysicianRequest.
 *
 * @author jthijssen@noxlogic.nl
 */
class PhysicianRequest extends FormRequest
{
    public function messages()
    {
        return [
            'name.*' => 'A valid name is required',
            'bsn.*' => 'A valid BSN number is required',
            "zipcode.*" => 'Zipcode + house number is not found in the BAG register',
            'email.*' => 'A valid email address is required',
            'house_number.*' => 'A valid house number is required',
            'phone.*' => 'A valid phone number is required',
            'practice_phone.*' => 'A valid phone number is required',
            'delivery_zipcode.*' => 'Zipcode + house number is not found in the BAG register',
            'delivery_house_number.*' => 'A valid house number is required',
            'organisation.*.code.required' => __('OTP code is required'),
        ];
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string'],
            'bsn' => ['required', new Base64()],
            'email' => ['required', 'email'],
            'phone' => ['required', 'regex:/[\+?[\d\s]+$/i'],
            'expected_vaccinations' => ['required', new Base64()],

            'organisation.*.name' => ['exclude_if:has_otp,0', 'required', 'string'],
            'organisation.*.code' => ['exclude_if:has_otp,0', 'required', 'otp'],

            'commerce_number' => ['exclude_if:has_otp,1', 'nullable', 'string', 'kvk'],
            'zipcode' => [
                'exclude_if:has_otp,1',
                'required',
                'string',
                'bag:zipcode,house_number',
                'regex:/^\d{4}\s*[A-Z]{2}$/i'
            ],
            'house_number' => ['exclude_if:has_otp,1', 'required', 'string'],
            'practice_phone' => ['exclude_if:has_otp,1', 'required', 'regex:/[\+?[\d\s]+$/i'],

            'delivery_name' => ['exclude_if:has_otp,1', 'nullable', 'min:3'],
            'delivery_zipcode' => [
                'exclude_without:delivery_name',
                'bag:delivery_zipcode,delivery_house_number',
                'regex:/^\d{4}\s*[A-Z]{2}$/i'
            ],
            'delivery_house_number' => ['exclude_without:delivery_name', 'required', 'string'],
        ];
    }
}
