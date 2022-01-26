<?php

namespace App\Http\Controllers;

use Dossiers;
use Auth;
use App\Models\User;
use App\Models\VaccineBatch;
use Illuminate\Http\JsonResponse;
use Illuminate\Contracts\View\View;
use App\Http\Requests\LookupBsnRequest;
use App\Http\Requests\DossierStoreRequest;
use Illuminate\Contracts\View\Factory;

/**
 * Class DossierController.
 *
 * Only used during ZKVI mode
 *
 * @package App\Http\Controllers
 */
class DossierController extends BaseController
{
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
        $dossier = Dossiers::import($request->all(), $user);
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
        $result = Dossiers::getNameFromRequest($request);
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
}
