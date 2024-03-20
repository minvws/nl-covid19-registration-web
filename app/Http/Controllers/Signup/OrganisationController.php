<?php

declare(strict_types=1);

namespace App\Http\Controllers\Signup;

use App\Dto\Contact;
use App\Http\Requests\Signup\OrganisationRequest;
use App\Models\H7Organisation;
use App\Models\Otp;
use App\Services\Signup\Bag\BagService;
use App\Services\Signup\DtoContactOtpService;
use App\Services\Signup\DtoService;
use App\Services\Signup\HmacService;
use App\Services\Signup\Kvk\KvkService;
use Exception;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use Minvws\HorseBattery\PasswordGenerator;

/**
 * Class Controller
 * @package App\Http\Controllers
 */
class OrganisationController extends BaseController
{
    use ValidatesRequests;

    public function __construct(
        protected BagService $bagService,
        protected KvkService $kvkService,
        protected PasswordGenerator $passwordGenerator,
        protected HmacService $hmacService,
        protected DtoService $dtoService,
        protected DtoContactOtpService $contactOtpService,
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

        return view('signup.organisation.index');
    }

    /**
     * @param OrganisationRequest $request
     * @return RedirectResponse|Application|Factory|View
     */
    public function confirm(OrganisationRequest $request)
    {
        if (!config('registration.enabled')) {
            return Redirect::to(config('registration.redirect_url'));
        }
        // Save request in case we want to go back, except the encrypted fields
        $formData = $request->all();
        unset($formData['expected_vaccinations']);
        Session::put('request', $formData);

        $bagResult = $this->bagService->query($request->get('zipcode') . " " . $request->get('house_number')) ?? [];
        $kvkResult = $this->kvkService->getProfile($request->get('commerce_number'), true) ?? [];

        $model = H7Organisation::createFromRequest($request, $kvkResult, $bagResult);

        $this->createOtpCodes($model);

        // Store uuid for confirmation
        Session::put('organisation_uuid', $model->id);

        $dto = $this->dtoService->createOrganisationFromModel($model);
        return view('signup.organisation.confirm')
            ->with('uuid', $model->id)
            ->with('organisation', $dto);
    }

    /**
     * @return RedirectResponse|Application|Factory|View
     * @throws Exception
     */
    public function store()
    {
        if (!config('registration.enabled')) {
            return Redirect::to(config('registration.redirect_url'));
        }
        $uuid = Session::get('organisation_uuid');

        // Confirmed the organisation. Save as such in the DB
        /** @var H7Organisation $organisation */
        $organisation = H7Organisation::where('id', $uuid)->firstOrFail();
        $organisation->confirmed = true;
        $organisation->save();

        $organisationDto = $this->dtoService->createOrganisationFromModel($organisation);

        // Remove request data since we don't want to show it anymore when we go back to the main page
        Session::remove('request');

        return view('signup.organisation.confirmed')
            ->with('organisation', $organisationDto);
    }

    /**
     * @return RedirectResponse|Application|Factory|View
     */
    public function printRequest()
    {
        if (!config('registration.enabled')) {
            return Redirect::to(config('registration.redirect_url'));
        }
        $uuid = Session::get('organisation_uuid');

        $organisation = H7Organisation::where('id', $uuid)->firstOrFail();
        $organisationDto = $this->dtoService->createOrganisationFromModel($organisation);

        return view('signup.organisation.print')
            ->with('organisation', $organisationDto);
    }

    /**
     * Generate OTPs codes for the contacts in the organisation and store them in our database
     *
     * @param H7Organisation $model
     */
    protected function createOtpCodes(H7Organisation $model): void
    {
        if (!is_array($model->contact)) {
            $model->contact = array();
        }

        foreach ($model->contact as $contact) {
            $otpPass = $this->passwordGenerator->generate(4);
            $otpHash = $this->hmacService->generateHmac($otpPass);

            Otp::create([
                'organisation_id' => $model->id,
                'otp_hash' => $otpHash,
            ]);

            $tmp = new Contact($contact['name'], $contact['function']);
            $this->contactOtpService->storeOtpCode($tmp, $otpPass);
        }
    }
}
