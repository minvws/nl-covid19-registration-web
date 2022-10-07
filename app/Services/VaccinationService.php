<?php

declare(strict_types=1);

namespace App\Services;

use App\LogEvents\VaccinationCreateEvent;
use App\Models\User;
use JsonException;
use App\Models\Vaccination;
use MinVWS\Logging\Laravel\LogService;

/**
 * Class VaccinationService
 *
 */
class VaccinationService
{
    protected LogService $logService;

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
        "vaccination_booster",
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

    public function __construct(LogService $logService)
    {
        $this->logService = $logService;
    }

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

                $adminEmail = $user->email;
                $adminName = $user->name;

                /** @var User|null $admin */
                $admin = $user->createdby;
                if (!is_null($admin)) {
                    $adminEmail = $admin->email;
                    $adminName = $admin->name;
                }

                $vaccination = Vaccination::create([
                    'registration' => json_encode(array_merge(
                        $data,
                        [
                            'registrant' => $user->email,
                            'registrant_name' => $user->name,
                            "user_role" => $user->is_admin ? "admin" : "registrant",
                            'admin_name' => $adminName,
                            'admin_email' => $adminEmail,
                            "organisation" => $user->organisation ? $user->organisation->agb_code : 'Onbekend',
                            'datetime' => now()->toIso8601String(),
                        ]
                    ), JSON_THROW_ON_ERROR),
                ]);

                $this->logService->log(
                    new VaccinationCreateEvent(
                        actor: $user,
                        target: $user,
                        data: [
                            'organisation_id' => $user->organisation_id,
                            'user_id' => $user->id,
                        ],
                        source: config('app.name')
                    )
                );
            } catch (JsonException $e) {
                $errors[$idx] = "Entry was not correctly imported";
            }
        }
        return $errors;
    }
}
