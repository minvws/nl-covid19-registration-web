<?php

namespace App\Http\Requests;

use App\Rules\Base64;
use App\Rules\Pubkey;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

/**
 * Class VaccinationImportRequest.
 */
class VaccinationImportRequest extends FormRequest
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
            'vaccinations.*.type' => ['required', new Base64],
            'vaccinations.*.bsn' => ['required', new Base64],
            'vaccinations.*.lot_number' => ['required', new Base64],
            'vaccinations.*.location' => ['required', new Base64],
            'vaccinations.*.zorgnummer' => ['required', new Base64],
            'vaccinations.*.surname' => ['required', new Base64],
            'vaccinations.*.date_of_birth' => ['required', new Base64],
            'vaccinations.*.date_of_vaccination' => ['required', new Base64],
            'vaccinations.*.note' => ['required', new Base64],
            'vaccinations.*.vaccine_name' => ['required', new Base64],
            'vaccinations.*.vaccination_number' => ['required', new Base64],
            'vaccinations.*.agb_code' => ['required', new Base64],
            'vaccinations.*.applicator' => ['required', new Base64],
            'vaccinations.*.applicator_function' => ['required', new Base64],
            'vaccinations.*.selection_criterion' => ['required', new Base64],
            'vaccinations.*.pubkey' => ['required', new Pubkey],
        ];
    }
}
