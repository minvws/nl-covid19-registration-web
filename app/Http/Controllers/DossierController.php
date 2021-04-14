<?php

namespace App\Http\Controllers;

use Auth;
use Dossiers;
use App\Models\User;
use App\Models\VaccineBatch;
use Illuminate\Http\JsonResponse;
use Illuminate\Contracts\View\View;
use App\Http\Requests\LookupBsnRequest;
use App\Http\Requests\DossierStoreRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\Foundation\Application;

/**
 * Class DossierController.
 *
 * Only used during ZKVI mode
 *
 * @package App\Http\Controllers
 */
class DossierController extends BrbaController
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
            'vaccineProductNames' => VaccineBatch::distinct()->pluck('product_name'),
            'vaccinationBatches' => VaccineBatch::all()
        ]);
    }

    /**
     * Create a new medical dossier
     *
     * This is only used during ZKVI mode
     *
     * @return JsonResponse
     */
    public function store(DossierStoreRequest $request)
    {
        /** @var User $user */
        $user = Auth::user();

        // Create the medical dossier
        $dossier = Dossiers::import([$request->all()], $user);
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
    public function lookup(LookupBsnRequest $request)
    {
        /** @var mixed $result */
        $result = Dossiers::getNameFromRequest($request);
        if (!$result) {
            return response()->json([
                "errors" => "Unable to get name"
            ]);
        }

        // TODO: service method should return something cleaner here
        return response()->json([
            "firstNames" => $result["firstNames"]["Werkelijk"],
            "prefixSurname" => $result["prefixSurname"]["Werkelijk"],
            "surname" => $result["surname"]["Werkelijk"],
        ]);
    }
}
