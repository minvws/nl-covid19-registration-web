<?php

namespace App\Services;

use App\Models\User;
use JsonException;
use App\Models\Vaccination;

/**
 * Class VaccinationService
 *
 */
class VaccinationService
{
    protected const ALLOWED_FIELDS = [
        "source",
        "type",
        "bsn",
        "zorgnummer",
        "surname",
        "date_of_birth",
        "date_of_vaccination",
        "lot_number",
        "location",
        "note",
        "vaccine_name",
        "vaccination_number",
        "agb_code",
        "applicator",
        "applicator_function",
        "selection_criterion",
        "row_number",
        "filename",
        "gender",
        "identifier",
        "first_name",
        "sedula",
        "prefix_surname",
        "island_code",
        "street_name",
        "dossier_id"
    ];

    /**
     * Import vaccinations
     *
     * @param array $vaccinations
     * @param User $user
     * @return array
     */
    public function import(array $vaccinations, User $user)
    {
        $errors = [];
        foreach ($vaccinations as $idx => $data) {
            try {
                // Filter only allowed fields
                $allowed_fields = self::ALLOWED_FIELDS;
                $data = array_filter($data, function ($key) use ($allowed_fields) {
                    return in_array($key, $allowed_fields);
                }, ARRAY_FILTER_USE_KEY);

                if (is_null($data)) {
                    // No data found
                    continue;
                }

                Vaccination::create([
                    'registration' => json_encode(array_merge(
                        $data,
                        [
                            'registrant' => $user->email,
                            'datetime' => now()->toIso8601String(),
                        ]
                    ), JSON_THROW_ON_ERROR),
                ]);
            } catch (JsonException $e) {
                $errors[$idx] = "Entry was not correctly imported";
            }
        }
        return $errors;
    }
}
