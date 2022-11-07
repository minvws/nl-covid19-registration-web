<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\BsnLookup\BsnLookupInterface;
use App\Services\DossierService;
use Auth;
use App\Models\User;
use App\Models\VaccineBatch;
use App\Http\Requests\DossierStoreRequest;
use App\Http\Requests\LookupBsnRequest;
use App\Rules\DossierImportRules;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Class DossierController.
 *
 * Only used during ZKVI mode
 *
 * @package App\Http\Controllers
 */
class DossierController extends BaseController
{
    protected DossierService $dossierService;
    protected BsnLookupInterface $bsnLookup;

    public function __construct(DossierService $dossierService, BsnLookupInterface $bsnLookup)
    {
        $this->dossierService = $dossierService;
        $this->bsnLookup = $bsnLookup;
    }

    /**
     * Get the medical dossier create page
     *
     * This is only used during ZKVI mode
     *
     * @return Factory|View
     */
    public function create()
    {
        return view('dossier.create', [
            'vaccinationBatches' => $vaccinationBatches = VaccineBatch::orderBy('entry_date', 'ASC')->get(),
            'vaccineProductNames' => $vaccinationBatches->pluck('product_name')->unique()->values(),
            'user' => Auth::user(),
        ]);
    }

    /**
     * Create a new medical dossier
     *
     * This is only used during ZKVI mode
     *
     * @param DossierStoreRequest $request
     * @return JsonResponse
     */
    public function store(DossierStoreRequest $request): JsonResponse
    {
        /** @var User $user */
        $user = Auth::user();

        // Create the medical dossier
        $dossier = $this->dossierService->create($request->all(), $user);
        if (!$dossier) {
            return response()->json([
                "errors" => [
                    'bsn' => __('Invalid data received!')
                ]
                ], 400);
        }

        return response()->json([
            "dossierId" => $dossier->dossier_id
        ]);
    }

    /**
     * Lookup name details from bsn
     *
     * This is only used during ZKVI mode
     *
     * @param  LookupBsnRequest $request
     * @return JsonResponse
     */
    public function lookup(LookupBsnRequest $request): JsonResponse
    {
        /** @var mixed $result */
        $result = $this->bsnLookup->lookup($request);
        if (!$result) {
            return response()->json([
                "errors" => "Unable to get name"
            ]);
        }

        return response()->json([
            "first_name" => $result["firstNames"],
            "prefix_surname" => $result["prefixSurname"],
            "surname" => $result["surname"],
            "location" => $result["location"],
            "dossiers" => $result["dossiers"],
            "bsn_external" => $result["bsn_external"],
        ]);
    }

    /**
     * Get the csv import view
     *
     * @return View|Factory
     */
    public function getImport()
    {
        return view('dossier.import', [
            'vaccinationBatches' => $vaccinationBatches = VaccineBatch::orderBy('entry_date', 'ASC')->get(),
            'vaccineProductNames' => $vaccinationBatches->pluck('product_name')->unique()->values(),
        ]);
    }

    /**
     * Imports a batch of dossiers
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
        $user = auth()->user();

        // Manually validate the data, so we don't get redirected on failures
        $rules = new DossierImportRules();
        $validator = \Validator::make($request->all(), $rules->getRules());
        if ($validator->fails()) {
            return new JsonResponse(['errors' => $validator->errors()], Response::HTTP_BAD_REQUEST);
        }

        $errors = $this->dossierService->import($request->dossiers, $user);

        $status = count($errors) ? Response::HTTP_UNPROCESSABLE_ENTITY : Response::HTTP_OK;
        return new JsonResponse(['errors' => $errors], $status);
    }
}
