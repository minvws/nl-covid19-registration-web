<?php

declare(strict_types=1);

namespace App\Http\Requests\Signup;

use App\Rules\Base64;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Class AccountRequest.
 *
 * @author jthijssen@noxlogic.nl
 */
class AccountRequest extends FormRequest
{
    public function messages()
    {
        return [
            'company.*' => 'Company is required',
            'commerce_number.*' => 'A valid commerce number is required',
            'zipcode.bag' => 'Postcode + house number is not found in the BAG register',
            'house_number.*' => 'A valid house number is required',
            'contact_name.*' => 'A valid contact name is required',
            'email.*' => 'A valid email address is required',
            'phone.*' => 'A valid phone number is required',
            'bsn.*' => 'A valid BSN number is required',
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
            'company' => ['required', 'string'],
            'commerce_number' => ['required', 'string', 'kvk'],
            'zipcode' => ['required', 'string', 'bag', 'regex:/^\d{4}\s*[A-Z]{2}$/i'],
            'house_number' => ['required', 'string'],
            'contact_name' => ['required', 'string'],
            'email' => ['required', 'email'],
            'phone' => ['required', 'regex:/[\+?[\d\s]+$/i'],
            'bsn' => ['required', new Base64()],
        ];
    }
}
