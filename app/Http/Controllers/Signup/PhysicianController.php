<?php

declare(strict_types=1);

namespace App\Http\Controllers\Signup;

use App\Http\Requests\Signup\PhysicianRequest;
use App\Models\AccountRequest;
use App\Services\Signup\DtoService;
use App\Services\Signup\HmacService;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Session;

/**
 * Class Controller
 * @package App\Http\Controllers
 */
class PhysicianController extends BaseController
{
    use ValidatesRequests;

    /** @var DtoService */
    protected $dtoService;
    /** @var HmacService */
    protected $hmacService;

    /**
     * RequestController constructor.
     *
     * @param DtoService $dtoService
     * @param HmacService $hmacService
     */
    public function __construct(DtoService $dtoService, HmacService $hmacService)
    {
        $this->dtoService = $dtoService;
        $this->hmacService = $hmacService;
    }

    /**
     * @return Application|Factory|View
     */
    public function index()
    {
        // In case we have a request in the session, use that data
        $oldFormData = Session::get('request', []);

        return view('signup.physician/index', $oldFormData);
    }

    /**
     * @param PhysicianRequest $request
     * @return Application|Factory|View
     * @throws GuzzleException
     */
    public function confirm(PhysicianRequest $request)
    {
        // Save request in case we want to go back, except the encrypted fields
        $formData = $request->all();
        unset($formData['bsn']);
        unset($formData['expected_vaccinations']);
        Session::put('request', $formData);

        $physician = $this->dtoService->createPhysicianFromRequest($request);
        Session::put('physician', $physician);

        return view('signup.physician/confirm')
            ->with('physician', $physician);
    }

    /**
     * @return Application|Factory|View|\Illuminate\Http\RedirectResponse
     */
    public function store()
    {
        $physician = Session::get('physician');
        if (is_null($physician)) {
            throw new \RuntimeException("session expired");
        }

        try {
            $data = $this->dtoService->createExportDataFromPhysician($physician);
            AccountRequest::create([
                'registration' => json_encode($data, JSON_THROW_ON_ERROR),
            ]);
        } catch (\JsonException $e) {
            return redirect()->route('signup.physician.index')
                ->withErrors(['error' => __('Invalid data received!')]);
        }

        // Remove request data
        Session::remove('request');

        return view('signup.physician/confirmed')
            ->with('physician', $physician);
    }

    /**
     * @return Application|Factory|View
     */
    public function printRequest()
    {
        $physician = Session::get('physician');
        if (is_null($physician)) {
            throw new \RuntimeException("session expired");
        }

        return view('signup.physician/print')
            ->with('physician', $physician);
    }
}
