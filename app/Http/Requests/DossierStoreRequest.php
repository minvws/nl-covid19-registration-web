<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Rules\Base64;
use App\Rules\Pubkey;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

/**
 * Class VaccinationStoreRequest.
 */
class DossierStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return Auth::guard()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array|string>
     */
    public function rules(): array
    {
        return [
            'bsn' => ['required', new Base64()],
            'lot_number' => ['required', new Base64()],
            'location' => ['required', new Base64()],
            'surname' => ['required', new Base64()],
            'date_of_birth' => ['required', new Base64()],
            'date_of_vaccination' => ['required', new Base64()],
            'note' => ['required', new Base64()],
            'vaccine_name' => ['required', new Base64()],
            'vaccination_number' => ['nullable', new Base64()],
            'vaccination_booster' => ['nullable', new Base64()],
            'agb_code' => ['required', new Base64()],
            'health_declaration' => ['required', new Base64()],
            'applicator_function' => ['required', new Base64()],
            'selection_criterion' => ['required', new Base64()],
            'bsn_external' => ['nullable'],
            'pubkey' => ['required', new Pubkey()],
        ];
    }
}
