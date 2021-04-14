<?php

namespace App\Http\Controllers;

use App\Http\Requests\DossierVaccinationRequest;
use Validator;
use Dossiers;
use Vaccinations;
use JsonException;
use App\Models\User;
use App\Models\AgbCode;
use App\Models\Vaccination;
use App\Models\VaccineBatch;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use App\Rules\VaccinationImportRules;
use Illuminate\Http\RedirectResponse;
use Illuminate\Contracts\View\Factory;
use App\Http\Requests\VaccinationStoreRequest;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Requests\ValidateVaccinationRequest;

/**
 * Class VaccinationController.
 *
 * @package App\Http\Controllers
 * @author annejan@noprotocol.nl
 */
class VaccinationController extends BrbaController
{
    /**
     * Show the form for creating a new resource.
     *
     * @return View|Factory
     */
    public function create()
    {
        return view('vaccinations.create', [
            'vaccineProductNames' => VaccineBatch::distinct()->pluck('product_name'),
            'vaccinationBatches' => VaccineBatch::all()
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
        $errors = Vaccinations::import([$request->all()], $user);
        if ($errors) {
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
            'vaccineProductNames' => VaccineBatch::distinct()->pluck('product_name'),
            'vaccinationBatches' => VaccineBatch::all()
        ]);
    }

    /**
     * Get the zkvi import view
     *
     * @return View|Factory
     */
    public function getDossierImport()
    {
        return view('vaccinations.dossierImport', [
            'vaccineProductNames' => VaccineBatch::distinct()->pluck('product_name'),
            'vaccinationBatches' => VaccineBatch::all()
        ]);
    }

    /**
     * Store dossier vaccination
     *
     * @return View|Factory|RedirectResponse
     */
    public function storeDossierVaccination(DossierVaccinationRequest $request)
    {
        $dossier = Dossiers::findByDossierId($request->dossier_id);
        if (!$dossier) {
            // TODO: do this check and redirect in the request
            return redirect()->route(config('routes.vaccinations') . '.dossier.import')
                ->withErrors(['dossier_id' => __('Dossier id is invalid')]);
        }

        if ($dossier->synchronised_at) {
            // The dossier has been synchronised already, don't allow this entry
            return redirect()->route(config('routes.vaccinations') . '.dossier.import')
                ->withErrors(['dossier_id' => __('Dossier id has been used before')]);
        }

        /** @var User $user */
        $user = Auth::user();
        $errors = Vaccinations::import([$request->all()], $user);
        if ($errors) {
            return redirect()->route(config('routes.vaccinations') . '.dossier.import')
                ->withErrors(['dossier_id' => __('Invalid data received!')]);
        }

        return redirect()->route(config('routes.vaccinations') . '.dossier.import')
        ->with('success', __('Vaccination registered.'));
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

        $errors = Vaccinations::import($request->vaccinations, $user);

        $status = count($errors) ? Response::HTTP_BAD_REQUEST : Response::HTTP_OK;
        return new JsonResponse(['errors' => $errors], $status);
    }
}
