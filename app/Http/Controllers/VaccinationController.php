<?php

namespace App\Http\Controllers;

use Validator;
use JsonException;
use App\Models\User;
use App\Models\Vaccination;
use App\Models\VaccineBatch;
use App\Rules\VaccinationImportRules;
use App\Http\Requests\VaccinationStoreRequest;
use App\Http\Requests\ValidateVaccinationRequest;
use App\Models\AgbCode;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Class VaccinationController.
 *
 * @package App\Http\Controllers
 * @author annejan@noprotocol.nl
 */
class VaccinationController extends BrbaController
{
    protected const FIELDS = [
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
        "street_name"
    ];

    /**
     * Show the form for creating a new resource.
     *
     * @return View|Factory
     */
    public function create()
    {
        return view('vaccinations.create', [
            "vaccineProductNames" => VaccineBatch::distinct("product_name")->pluck("product_name"),
            "vaccinationBatches" => VaccineBatch::all()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param VaccinationStoreRequest $request
     * @return RedirectResponse
     */
    public function store(VaccinationStoreRequest $request): RedirectResponse
    {
        if ($request->get('js_detected') !== "1") {
            return redirect()->route(config('routes.vaccinations') . '.create')
                ->withErrors(['bsn' => __('Javascript not detected')]);
        }

        /** @var User $user */
        $user = Auth::user();
        try {
            Vaccination::create([
                'registration' => json_encode(
                    array_merge($request->only(self::FIELDS), [
                        'registrant' => $user->email,
                        'datetime' => now()->toIso8601String(),
                    ]),
                    JSON_THROW_ON_ERROR
                ),
            ]);
        } catch (JsonException $e) {
            return redirect()->route(config('routes.vaccinations') . '.create')
                ->withErrors(['bsn' => __('Invalid data received!')]);
        }

        return redirect()->route(config('routes.vaccinations') . '.create')
            ->with('success', __('Vaccination registered.'));
    }

    /**
     * Get the csv import view
     *
     * @return View|Factory
     */
    public function getImport()
    {
        return view('vaccinations.import', [
            "vaccineProductNames" => VaccineBatch::distinct("product_name")->pluck("product_name"),
            "vaccinationBatches" => VaccineBatch::all()
        ]);
    }

    /**
     * Validates vaccinations using post request
     *
     * This method is used to check form values that cannot be validated
     * client side.
     *
     * @param ValidateVaccinationRequest $request
     * @return JsonResponse
     */
    public function validateVaccinations(ValidateVaccinationRequest $request): JsonResponse
    {
        $errors = [];
        foreach ($request->vaccinations as $vaccination) {
            if (!array_key_exists("row", $vaccination)) {
                continue;
            }
            if (!array_key_exists("agb_code", $vaccination)) {
                continue;
            }

            // Remove leading zeros in the agb code before checking
            $agbCode = AgbCode::where("code", ltrim($vaccination["agb_code"], '0'))->first();
            if (!$agbCode) {
                $errors[] = collect([
                    "key" => "agb_code",
                    "error" => __("Agb code does not exists"),
                    "row" => $vaccination["row"],
                    "agb_code" => __("Agb code does not exists")
                ]);
            }
        }

        return new JsonResponse(
            ["errors" => $errors],
            count($errors) > 0 ? Response::HTTP_BAD_REQUEST : Response::HTTP_OK
        );
    }

    /**
     * Imports a batch of vaccinations
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function import(Request $request): JsonResponse
    {
        if (! Auth::check()) {
            return response()->json([], Response::HTTP_FORBIDDEN);
        }

        /** @var User $user */
        $user = Auth::user();

        // Manually validate the data, so we don't get redirected on failures
        $rules = new VaccinationImportRules();
        $validator = Validator::make($request->all(), $rules->getRules());
        if ($validator->fails()) {
            return new JsonResponse(['errors' => $validator->errors()], Response::HTTP_BAD_REQUEST);
        }

        $errors = [];
        foreach ($request->vaccinations as $idx => $data) {
            try {
                // Filter only allowed fields
                $allowed = self::FIELDS;
                $data = array_filter($data, function ($key) use ($allowed) {
                    return in_array($key, $allowed);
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

        $status = count($errors) ? Response::HTTP_BAD_REQUEST : Response::HTTP_OK;
        return new JsonResponse(['errors' => $errors], $status);
    }
}
