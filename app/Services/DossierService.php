<?php

namespace App\Services;

use App\Http\Requests\LookupBsnRequest;
use JsonException;
use App\Models\User;
use App\Models\Dossier;
use Config;
use Exception;
use Illuminate\Support\Facades\Http;

/**
 * Class DossierService
 *
 */
class DossierService
{
    protected const ALLOWED_FIELDS = [
        "bsn",
        "surname",
        "date_of_birth",
        "date_of_vaccination",
        "lot_number",
        "location",
        "note",
        "vaccine_name",
        "vaccination_number",
        "agb_code",
        "applicator_function",
        "selection_criterion",
        "rivm_opt_in"
    ];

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
     * Import dossiers
     *
     * @param array $data
     * @param User $user
     * @return Dossier|false
     */
    public function import(array $data, User $user)
    {
        // Filter only allowed fields
        $allowed_fields = self::ALLOWED_FIELDS;
        $data = array_filter($data, function ($key) use ($allowed_fields) {
            return in_array($key, $allowed_fields);
        }, ARRAY_FILTER_USE_KEY);

        try {
            return Dossier::create([
                'dossier_id' => $this->generateUniqueCode(),
                'registration' => json_encode(array_merge(
                    $data,
                    [
                        'registrant' => $user->email,
                        'datetime' => now()->toIso8601String(),
                    ]
                ), JSON_THROW_ON_ERROR),
            ]);
        } catch (JsonException $e) {
            return false;
        }
    }

    /**
     * Generate code for the dossier
     *
     * Uses z-32
     *
     * @return string
     */
    public function generateCode()
    {
        // 0    y   8   e   16  o   24  a
        // 1    b   9   j   17  t   25  3
        // 2    n   10  k   18  1   26  4
        // 3    d   11  m   19  u   27  5
        // 4    r   12  c   20  w   28  h
        // 5    f   13  p   21  i   29  7
        // 6    g   14  q   22  s   30  6
        // 7    8   15  x   23  z   31  9
        // https://en.wikipedia.org/wiki/Base32#z-base-32

        $map = [
            "y", "b", "n", "d", "r", "f", "g", "8", "e", "j", "k", "m",
            "c", "p", "q", "x", "o", "t", "1", "u", "w", "i", "s", "z",
            "a", "3", "4", "5", "h", "7", "6", "9"
        ];

        $dossierId = "";
        for ($i = 0; $i < 6; $i++) {
            $value = random_int(0, 31);
            $dossierId .= $map[$value];
        }
        return $dossierId;
    }


    /**
     * @return string
     */
    public function generateUniqueCode()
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
     * @param  LookupBsnRequest $request
     * @return mixed|false
     */
    public function getNameFromRequest(LookupBsnRequest $request)
    {
        $zkviHost = Config::get("app.zkvi_bsn_endpoint");
        if (!$zkviHost) {
            throw new Exception("zkviHost is not set");
        }

        $token = Config::get("crypto.zkvi_token");
        if (!$token) {
            throw new Exception("zkvi api tokenis not set");
        }

        $response = Http::post($zkviHost, [
            'bsn' => $request->bsn,
            'date_of_birth' => $request->date_of_birth,
            'access_token' => $token,
            "public_key" => $request->pubkey,
        ]);

        $result = $response->json();

        if ($result['errors']) {
            return false;
        }

        return $result['data'];
    }
}
