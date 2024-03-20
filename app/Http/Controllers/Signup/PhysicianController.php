<?php

declare(strict_types=1);

namespace App\Http\Controllers\Signup;

use App\Http\Requests\Signup\PhysicianRequest;
use App\Models\AccountRequest;
use App\Services\Signup\DtoService;
use App\Services\Signup\HmacService;
use App\Services\SmimeService;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use JsonException;

/**
 * Class Controller
 * @package App\Http\Controllers
 */
class PhysicianController extends BaseController
{
    use ValidatesRequests;

    public function __construct(
        protected DtoService $dtoService,
        protected HmacService $hmacService
    ) {
    }

    /**
     * @return RedirectResponse|Application|Factory|View
     */
    public function index()
    {
        if (!config('registration.enabled')) {
            return Redirect::to(config('registration.redirect_url'));
        }
        // In case we have a request in the session, use that data
        Session::flash('_old_input', Session::get('_old_input', Session::get('request', [])));

        return view('signup.physician.index');
    }

    /**
     * @param PhysicianRequest $request
     * @return RedirectResponse|Application|Factory|View
     */
    public function confirm(PhysicianRequest $request)
    {
        if (!config('registration.enabled')) {
            return Redirect::to(config('registration.redirect_url'));
        }
        // Save request in case we want to go back, except the encrypted fields
        $formData = $request->all();
        unset($formData['expected_vaccinations']);
        Session::put('request', $formData);

        $physician = $this->dtoService->createPhysicianFromRequest($request);
        Session::put('physician', $physician);

        return view('signup.physician/confirm')
            ->with('physician', $physician);
    }

    /**
     * @return Application|Factory|View|RedirectResponse
     */
    public function store()
    {
        if (!config('registration.enabled')) {
            return Redirect::to(config('registration.redirect_url'));
        }
        $physician = Session::get('physician');
        if (is_null($physician)) {
            return redirect()->route('signup.physician.index')
                ->withErrors(['error' => __('Session expired!')]);
        }

        try {
            $data = $this->dtoService->createExportDataFromPhysician($physician);

            $smimeService = new SmimeService(config('crypto.certificates_signup'));

            AccountRequest::create([
                'registration' => $smimeService->encrypt(json_encode($data, JSON_THROW_ON_ERROR) ?: ''),
            ]);
        } catch (JsonException) {
            return redirect()->route('signup.physician.index')
                ->withErrors(['error' => __('Invalid data received!')]);
        }

        // Remove request data
        Session::remove('request');

        return view('signup.physician/confirmed')
            ->with('physician', $physician);
    }

    /**
     * @return Application|Factory|View|RedirectResponse
     */
    public function printRequest()
    {
        if (!config('registration.enabled')) {
            return Redirect::to(config('registration.redirect_url'));
        }
        $physician = Session::get('physician');
        if (is_null($physician)) {
            return redirect()->route('signup.physician.index')
                ->withErrors(['error' => __('Session expired!')]);
        }

        return view('signup.physician/print')
            ->with('physician', $physician);
    }
}
