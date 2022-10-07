<?php

declare(strict_types=1);

namespace App\Services;

use App\Http\Requests\LookupBsnRequest;
use Illuminate\Support\Arr;
use JsonException;
use App\Models\User;
use App\Models\Dossier;
use Config;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * Class DossierService
 *
 */
class DossierService
{
    protected VaccinationService $vaccinationService;

    protected const ALLOWED_FIELDS = [
        "bsn",
        "first_name",
        "prefix_surname",
        "surname",
        "date_of_birth",
        "date_of_vaccination",
        "lot_number",
        "location",
        "health_declaration_notes",
        "vaccine_name",
        "vaccination_number",
        "vaccination_booster",
        "agb_code",
        "applicator_function",
        "selection_criterion",
        "rivm_opt_in",
        "doctor_opt_in",
    ];

    public function __construct(VaccinationService $vaccinationService)
    {
        $this->vaccinationService = $vaccinationService;
    }


    /**
     * Find by dossier id
     *
     * @param string $id
     * @return Dossier|null
     */
    public function findByDossierId(string $id)
    {
        return Dossier::where("dossier_id", $id)->first();
    }

    /**
     * Create dossier
     *
     * @param array $data
     * @param User $user
     * @return Dossier|false
     * @throws Exception
     */
    public function create(array $data, User $user)
    {
        $bsn_external = $data['bsn_external'] ?? null;

        // Filter only allowed fields
        $data = Arr::only($data, self::ALLOWED_FIELDS);

        $adminEmail = $user->email;
        $adminName = $user->name;

        /** @var User|null $admin */
        $admin = $user->createdby;
        if (!is_null($admin)) {
            $adminEmail = $admin->email;
            $adminName = $admin->name;
        }

        try {
            return Dossier::create([
                'dossier_id' => $this->generateUniqueCode(),
                'bsn_external' => $bsn_external,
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
        } catch (JsonException $e) {
            return false;
        }
    }

    /**
     * Import dossiers
     *
     * @param array $dossiers
     * @param User $user
     * @return array
     */
    public function import(array $dossiers, User $user)
    {
        $errors = [];
        foreach ($dossiers as $idx => $data) {
            \DB::beginTransaction();

            /** @var Dossier|null $dossier */
            $dossier = null;
            if ($data['dossier_id']) {
                $dossier = Dossier::whereDossierId($data['dossier_id'])->first();
                if (!$dossier) {
                    $errors[$idx] = __("Dossier ID not found: :dossierId", ["dossierId" => $data['dossier_id']]);
                }
            } else {
                $response = $this->create($data, $user);
                if ($response instanceof Dossier) {
                    $dossier = $response;
                } else {
                    $errors[$idx] = __("Dossier import was unsuccessful");
                }
            }

            if ($dossier) {
                $data['dossier_id'] = $dossier->dossier_id;
                $vaccinationErrors = $this->vaccinationService->import([$data], $user);
                if (count($vaccinationErrors)) {
                    $errors[$idx] = $vaccinationErrors[0];
                    \DB::rollBack();
                } else {
                    // Only save dossier if vaccine is created correctly
                    \DB::commit();
                }
            } else {
                \DB::rollBack();
            }
        }
        return $errors;
    }

    /**
     * Generate code for the dossier
     *
     * Uses Crockford's Base32
     *
     * @return string
     * @throws Exception
     */
    public function generateCode()
    {
        $symbols = [
            '0', '1', '2', '3', '4',
            '5', '6', '7', '8', '9',
            'A', 'B', 'C', 'D', 'E', 'F', 'G', 'H',
            'J', 'K', 'M', 'N', 'P', 'Q', 'R', 'S',
            'T', 'V', 'W', 'X', 'Y', 'Z',
            '*', '~', '$', '=', 'U',
        ];

        $dossierId = "";
        $check = 0;
        for ($i = 0; $i < 5; $i++) {
            $number = random_int(0, 31);
            $check = ($check * 32 + $number) % 37;
            $dossierId .= $symbols[$number];
        }

        // Add the check sumbol
        $dossierId .= $symbols[abs($check)];

        return $dossierId;
    }


    /**
     * @return string
     * @throws Exception
     */
    public function generateUniqueCode(): string
    {
        $code = $this->generateCode();
        while (Dossier::where('dossier_id', $code)->exists()) {
            $code = $this->generateCode();
        }
        return $code;
    }

    /**
     * Gets name from BSN
     *
     * Uses external API to request name from the bsn
     *
     * @param LookupBsnRequest $request
     * @return mixed|false
     * @throws Exception
     */
    public function getNameFromRequest(LookupBsnRequest $request)
    {
        $zkviHost = Config::get("app.zkvi_bsn_endpoint");
        if (!$zkviHost) {
            throw new Exception("Zkvi host is not set");
        }

        $token = Config::get("crypto.zkvi_bsn_token");
        if (!$token) {
            throw new Exception("Zkvi bsn  api token is not set");
        }

        $cert = Config::get("crypto.zkvi_bsn_certificate");
        if (!$cert) {
            throw new Exception("Zkvi bsn certificate not set");
        }

        $sslKey = Config::get("crypto.zkvi_bsn_ssl");
        if (!$sslKey) {
            throw new Exception("Zkvi bsn ssl key not set");
        }

        $caCert = Config::get("crypto.zkvi_bsn_ca");
        if (!$caCert) {
            throw new Exception("Zkvi bsn CA key not set");
        }

        /** @var User $user */
        $user = Auth::user();
        $adminEmail = $user->email;
        $adminName = $user->name;

        /** @var User|null $admin */
        $admin = $user->createdBy;
        if (!is_null($admin)) {
            $adminEmail = $admin->email;
            $adminName = $admin->name;
        }

        $response = Http::withOptions([
            'cert' => $cert,
            'ssl_key' => $sslKey,
            'verify' => $caCert,
        ])->post($zkviHost . "/lookup", [
            'bsn' => $request->bsn,
            'date_of_birth' => $request->date_of_birth,
            'access_token' => $token,
            'public_key' => $request->pubkey,
            'user_email' => $user->email,
            "user_name" => $user->name,
            "user_role" => $user->is_admin ? "admin" : "registrant",
            "organisation" => $user->organisation ? $user->organisation->agb_code : 'Onbekend',
            "admin_email" => $adminEmail,
            "admin_name" => $adminName
        ]);

        if ($response->status() == 500) {
            throw new Exception("Server failure on BSN endpoint");
        }

        if ($response->status() == 400) {
            throw new BadRequestHttpException("BSN doesn't match with date of birth");
        }

        if ($response->status() == 404) {
            throw new NotFoundHttpException("BSN was not found");
        }

        $result = $response->json();
        if (isset($result['errors']) && $result['errors']) {
            return false;
        }

        return $result['data'];
    }
}
