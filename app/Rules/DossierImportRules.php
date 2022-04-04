<?php

declare(strict_types=1);

namespace App\Rules;

/**
 * Class DossierImportRules.
 */
class DossierImportRules
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function getRules(): array
    {
        return [
            'dossiers.*.type' => ['required', new Base64()],
            'dossiers.*.bsn' => ['required', new Base64()],
            'dossiers.*.lot_number' => ['required', new Base64()],
            'dossiers.*.location' => ['required', new Base64()],
            'dossiers.*.zorgnummer' => ['required', new Base64()],
            'dossiers.*.first_name' => ['required', new Base64()],
            'dossiers.*.prefix_surname' => ['required', new Base64()],
            'dossiers.*.surname' => ['required', new Base64()],
            'dossiers.*.date_of_birth' => ['required', new Base64()],
            'dossiers.*.date_of_vaccination' => ['required', new Base64()],
            'dossiers.*.health_declaration_notes' => ['required', new Base64()],
            'dossiers.*.vaccine_name' => ['required', new Base64()],
            'dossiers.*.vaccination_number' => ['nullable', new Base64()],
            'dossiers.*.vaccination_booster' => ['nullable', new Base64()],
            'dossiers.*.agb_code' => ['required', new Base64()],
            'dossiers.*.applicator' => ['required', new Base64()],
            'dossiers.*.applicator_function' => ['required', new Base64()],
            'dossiers.*.selection_criterion' => ['required', new Base64()],
            'dossiers.*.responsible_physician' => ['required', new Base64()],
            'dossiers.*.row_number' => ['required', new Base64()],
            'dossiers.*.filename' => ['required', new Base64()],

            'dossiers.*.pubkey' => ['required', new Pubkey()],
        ];
    }
}
