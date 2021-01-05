<?php

namespace App\Http\Controllers;

use App\Http\Requests\VaccinationStoreRequest;
use App\Models\User;
use App\Models\Vaccination;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use JsonException;

/**
 * Class VaccinationController.
 *
 * @package App\Http\Controllers
 * @author annejan@noprotocol.nl
 */
class VaccinationController extends Controller
{
    const FIELDS = [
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
    ];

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
        if ($request->get('js_detected') !== "1") {
            return redirect()->route(config('routes.vaccinations').'.create', )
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
                    ]), JSON_THROW_ON_ERROR),
            ]);
        } catch (JsonException $e) {
            return redirect()->route(config('routes.vaccinations').'.create', )
                ->withErrors(['bsn' => __('Invalid data received!')]);
        }

        return redirect()->route(config('routes.vaccinations').'.create', )
            ->with('success', __('Vaccination registered.'));
    }
}
