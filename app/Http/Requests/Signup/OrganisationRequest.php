<?php

declare(strict_types=1);

namespace App\Http\Requests\Signup;

use App\Rules\Base64;
use App\Rules\Pubkey;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Class OrganisationRequest.
 *
 * @author jthijssen@noxlogic.nl
 */
class OrganisationRequest extends FormRequest
{
    public function messages()
    {
        return [
            'company.*' => 'Company is required',
            'category.*' => 'Category is required',
            'commerce_number.*' => 'A valid commerce number is required',
            'zipcode.bag' => 'Zipcode + house number is not found in the BAG register',
            'house_number.*' => 'A valid house number is required',
            'contact_name.*' => 'A valid contact name is required',
            'phone.*' => 'A valid phone number is required',
            'expected_vaccinations.*' => 'Expected vaccinations is verplicht.',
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
            'pubkey' => ['required', new Pubkey()],
            'contact' => ['required', 'array', 'min:1'],
            'contact.*.name' => ['required'],
            'contact.*.function' => ['required'],
            'company' => ['required', 'string'],
            'category' => ['required', Rule::In(config('organisation.categories'))],
            'commerce_number' => ['required', 'string', 'kvk'],
            'zipcode' => ['required', 'string', 'bag', 'regex:/^\d{4}\s*[A-Z]{2}$/i'],
            'house_number' => ['required', 'string'],
            'phone' => ['required', 'regex:/[\+?[\d\s]+$/i'],

            'signatory_name' => ['required', 'string'],
            'signatory_email' => ['required', 'email'],
            'signatory_phone' => ['required', 'regex:/[\+?[\d\s]+$/i'],

            'expected_vaccinations' => ['required', new Base64()],
        ];
    }
}
