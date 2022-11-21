<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\DossierVaccinationRequest;
use App\Services\DossierService;
use App\Services\VaccinationService;
use Illuminate\Contracts\Routing\ResponseFactory;
use MinVWS\Logging\Laravel\LogService;
use Validator;
use App\Models\User;
use App\Models\AgbCode;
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
class VaccinationController extends BaseController
{
    protected DossierService $dossierService;
    protected VaccinationService $vaccinationService;
    protected LogService $logService;

    public function __construct(
        DossierService $dossierService,
        VaccinationService $vaccinationService,
        LogService $logService
    ) {
        $this->dossierService = $dossierService;
        $this->logService = $logService;
        $this->vaccinationService = $vaccinationService;
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return View|Factory
     */
    public function create()
    {
        return view('vaccinations.create', [
            'vaccinationBatches' => $vaccinationBatches = VaccineBatch::orderBy('entry_date', 'ASC')->get(),
            'vaccineProductNames' => $vaccinationBatches->pluck('product_name')->unique()->values()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return View|Factory
     */
    public function createOld()
    {
        return view('vaccinations.create-old', [
            'vaccinationBatches' => $vaccinationBatches = VaccineBatch::orderBy('entry_date', 'ASC')->get(),
            'vaccineProductNames' => $vaccinationBatches->pluck('product_name')->unique()->values()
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
            return redirect()
                ->back()
                ->withErrors(['bsn' => __('Javascript not detected')]);
        }

        /** @var User $user */
        $user = Auth::user();
        $errors = $this->vaccinationService->import([$request->validated()], $user);
        if ($errors) {
            return redirect()
                ->back()
                ->withErrors(['bsn' => __('Invalid data received!')]);
        }

        return redirect()
            ->route('vaccinations.create')
            ->with('success', __('Confirmation, your registration has been sent. Beware: we are now checking the details of the registration. If we find any errors, we will show a notification. This could take some time.')); //phpcs:ignore
    }

    /**
     * Get the csv import view
     *
     * @return View|Factory
     */
    public function getImport()
    {
        return view('vaccinations.import', [
            'vaccinationBatches' => $vaccinationBatches = VaccineBatch::orderBy('entry_date', 'ASC')->get(),
            'vaccineProductNames' => $vaccinationBatches->pluck('product_name')->unique()->values()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return View|Factory
     */
    public function createDossierVaccination()
    {
        return view('vaccinations.create-dossier-vaccination', [
            'vaccinationBatches' => $vaccinationBatches = VaccineBatch::orderBy('entry_date', 'ASC')->get(),
            'vaccineProductNames' => $vaccinationBatches->pluck('product_name')->unique()->values()
        ]);
    }

    /**
     * Store dossier vaccination
     *
     * @return View|Factory|RedirectResponse
     */
    public function storeDossierVaccination(DossierVaccinationRequest $request)
    {
        $dossier = $this->dossierService->findByDossierId($request->dossier_id);
        if (!$dossier) {
            // TODO: do this check and redirect in the request
            return redirect()->route('vaccinations.dossier.create')
                ->withErrors(['dossier_id' => __('Dossier id is invalid')]);
        }

        if ($dossier->synchronised_at) {
            // The dossier has been synchronised already, don't allow this entry
            return redirect()->route('vaccinations.dossier.create')
                ->withErrors(['dossier_id' => __('Dossier id has been used before')]);
        }

        /** @var User $user */
        $user = Auth::user();
        $errors = $this->vaccinationService->import([$request->all()], $user);
        if ($errors) {
            return redirect()->route('vaccinations.dossier.create')
                ->withErrors(['dossier_id' => __('Invalid data received!')]);
        }

        return redirect()->route('vaccinations.dossier.create')
            ->with('success', __('Confirmation, your registration has been sent. Beware: we are now checking the details of the registration. If we find any errors, we will show a notification. This could take some time.')); //phpcs:ignore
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
     * @return JsonResponse|ResponseFactory|\Illuminate\Http\Response
     */
    public function import(Request $request): JsonResponse|ResponseFactory|\Illuminate\Http\Response
    {
        if (!auth()->check()) {
            return response('Unauthorized access forbidden', Response::HTTP_FORBIDDEN);
        }

        /** @var User $user */
        $user = Auth::user();

        // Manually validate the data, so we don't get redirected on failures
        $rules = new VaccinationImportRules();
        $validator = Validator::make($request->all(), $rules->getRules());
        if ($validator->fails()) {
            return new JsonResponse(['errors' => $validator->errors()], Response::HTTP_BAD_REQUEST);
        }

        $errors = $this->vaccinationService->import($request->vaccinations, $user);

        $status = count($errors) ? Response::HTTP_BAD_REQUEST : Response::HTTP_OK;
        return new JsonResponse(['errors' => $errors], $status);
    }
}
