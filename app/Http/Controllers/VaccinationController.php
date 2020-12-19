<?php

namespace App\Http\Controllers;

use App\Http\Requests\VaccinationStoreRequest;
use App\Models\Vaccination;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

/**
 * Class VaccinationController.
 *
 * @package App\Http\Controllers
 * @author annejan@noprotocol.nl
 */
class VaccinationController extends Controller
{
    /**
     * Show the form for creating a new resource.
     *
     * @return View|Factory
     */
    public function create()
    {
        return view('vaccinations.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param VaccinationStoreRequest $request
     * @return RedirectResponse
     */
    public function store(VaccinationStoreRequest $request): RedirectResponse
    {
        Vaccination::create($request->only([
            'bsn',
            'serial',
            'note',
            'location'
        ]));

        return redirect()->route(config('routes.vaccinations').'.create', )
            ->with('success', __('Vaccination registered.'));
    }
}
