<?php

namespace App\Rules;

use App\Rules\Base64;
use App\Rules\Pubkey;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

/**
 * Class VaccinationImportRules.
 */
class VaccinationImportRules
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function getRules(): array
    {
        return [
            'vaccinations.*.type' => ['required', new Base64()],
            'vaccinations.*.bsn' => ['required', new Base64()],
            'vaccinations.*.lot_number' => ['required', new Base64()],
            'vaccinations.*.location' => ['required', new Base64()],
            'vaccinations.*.zorgnummer' => ['required', new Base64()],
            'vaccinations.*.surname' => ['required', new Base64()],
            'vaccinations.*.date_of_birth' => ['required', new Base64()],
            'vaccinations.*.date_of_vaccination' => ['required', new Base64()],
            'vaccinations.*.note' => ['required', new Base64()],
            'vaccinations.*.vaccine_name' => ['required', new Base64()],
            'vaccinations.*.vaccination_number' => ['nullable', new Base64()],
            'vaccinations.*.vaccination_booster' => ['nullable', new Base64()],
            'vaccinations.*.agb_code' => ['required', new Base64()],
            'vaccinations.*.applicator' => ['required', new Base64()],
            'vaccinations.*.applicator_function' => ['required', new Base64()],
            'vaccinations.*.selection_criterion' => ['required', new Base64()],
            'vaccinations.*.row_number' => ['required', new Base64()],
            'vaccinations.*.filename' => ['required', new Base64()],

            'vaccinations.*.pubkey' => ['required', new Pubkey()],
        ];
    }
}
