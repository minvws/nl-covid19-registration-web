<?php

declare(strict_types=1);

namespace App\Services\Signup;

use App\Dto\Contact;
use App\Dto\Organisation as OrganisationDto;
use App\Dto\Physician;
use App\Http\Requests\Signup\PhysicianRequest;
use App\Models\H7Organisation;
use App\Models\Otp;
use App\Services\Signup\Bag\BagService;
use App\Services\Signup\Kvk\KvkService;
use Carbon\Carbon;

/**
 * Class DtoService
 *
 * Author jthijssen@noxlogic.nl
 */
class DtoService
{
    /**
     * DtoService constructor.
     *
     * @param BagService $bagService
     * @param KvkService $kvkService
     * @param HmacService $hmacService
     */
    public function __construct(
        protected BagService $bagService,
        protected KvkService $kvkService,
        protected HmacService $hmacService,
    ) {
    }

    public function createOrganisationFromModel(H7Organisation $model): OrganisationDto
    {
        $organisation = new OrganisationDto();

        $organisation->setCompany($model->company ?? '');
        $organisation->setCategory($model->category ?? '');
        $organisation->setCommerceNumber($model->commerce_number ?? '');
        $organisation->setZipcode($model->zipcode ?? '');
        $organisation->setHouseNumber($model->house_number ?? '');
        $organisation->setKvkInfo($model->kvk_info ?? []);
        $organisation->setBagInfo($model->bag_info ?? []);
        $organisation->setExpectedVaccinations($model->expected_vaccinations ?? '');
        $organisation->setSignatoryName($model->signatory_name ?? '');
        $organisation->setSignatoryEmail($model->signatory_email ?? '');
        $organisation->setSignatoryPhone($model->signatory_phone ?? '');
        $organisation->setCreatedAt(Carbon::createFromTimestamp(1600000000));

        // Hydrate contacts
        foreach ($model->contact as $c) {
            $contact = new Contact($c['name'], $c['function']);
            $organisation->addContact($contact);
        }

        return $organisation;
    }

    /**
     * @param PhysicianRequest $request
     * @return Physician
     */
    public function createPhysicianFromRequest(PhysicianRequest $request)
    {
        $physician = new Physician();

        $physician->setName($request->get('name', ''));
        $physician->setBsn($request->get('bsn', ''));
        $physician->setEmail($request->get('email', ''));
        $physician->setPhone($request->get('phone', ''));
        $physician->setExpectedVaccinations($request->get('expected_vaccinations', ''));
        $physician->setSignupWithOtp((bool)$request->get('has_otp', 0));
        $physician->setMetadata($request->getClientIp() ?? "", $request->userAgent() ?? "");
        $physician->setCreatedAt(Carbon::Now());

        $physician->setDeliveryName($request->get('delivery_name', ''));
        $physician->setDeliveryZipcode($request->get('delivery_zipcode', ''));
        $physician->setDeliveryHousenumber($request->get('delivery_house_number', ''));

        // Add BAG result for delivery if possible
        if ($physician->getDeliveryZipcode() !== "") {
            $bagResult = $this->bagService->query(
                $physician->getDeliveryZipcode() . " " . $physician->getDeliveryHousenumber()
            );

            if (!is_null($bagResult)) {
                $physician->setDeliveryBagInfo($bagResult['_embedded']['zoekresultaten'][0] ?? []);
            }
        }

        if ($request->get('has_otp', false)) {
            $this->addOrganisationsByOTP($physician, $request->get('organisation'));
        } else {
            $this->addCustomOrganisation($physician, $request);
        }

        return $physician;
    }

    /**
     * Creates export data structure from the given physician
     *
     * @param Physician $physician
     * @return array
     */
    public function createExportDataFromPhysician(Physician $physician): array
    {
        $data = [
            'name' => $physician->getName(),
            'bsn' => $physician->getBsn(),
            'email' => $physician->getEmail(),
            'phone' => $physician->getPhone(),
            'expected_vaccinations' => $physician->getExpectedVaccinations(),
            'signup_with_otp' => $physician->isSignupWithOtp() ? 1 : 0,
            'metadata' => $physician->getMetadata(),
            'created_at' => $physician->getCreatedAt()->toISOString(),
            'delivery_name' => $physician->getDeliveryName(),
            'delivery_zipcode' => $physician->getDeliveryZipcode(),
            'delivery_house_number' => $physician->getDeliveryHousenumber(),
        ];
        if ($physician->getDeliveryZipcode() !== "") {
            $data['delivery_bag_result'] = $physician->getDeliveryBagInfo();
        }

        if (!$physician->isSignupWithOtp()) {
            $org = $physician->getFirstOrganisation();

            $data['organisations'] = [];
            $data['organisations'][] = [
                'practice_name' => $org->getPracticeName(),
                'commerce_number' => $org->getCommerceNumber(),
                'zipcode' => $org->getZipcode(),
                'house_number' => $org->getHouseNumber(),
                'practice_phone' => $org->getPracticePhone(),
                'kvk_info' => $org->getKvkInfo(),
                'bag_info' => $org->getBagInfo(),
            ];
        } else {
            $data['organisations'] = [];
            foreach ($physician->getOrganisations() as $org) {
                $data['organisations'][] = [
                    'company' => $org->getCompany(),
                    'commerce_number' => $org->getCommerceNumber(),
                    'zipcode' => $org->getZipcode(),
                    'house_number' => $org->getHouseNumber(),
                    'expected_vaccinations' => $org->getExpectedVaccinations(),
                    'created_at' => $org->getCreatedAt()->toISOString(),
                    'kvk_info' => $org->getKvkInfo(),
                    'bag_info' => $org->getBagInfo(),
                ];
            }
        }

        return $data;
    }

    /**
     * @param Physician $physician
     * @param array $organisationCodes
     */
    protected function addOrganisationsByOTP(Physician $physician, array $organisationCodes): void
    {
        foreach ($organisationCodes as $orgCodes) {
            $model = $this->getOrganisationFromOtp($orgCodes['code'] ?? "");
            if (is_null($model)) {
                continue;
            }

            $org = new OrganisationDto();
            $org->setCompany($model->company);
            $org->setCommerceNumber($model->commerce_number);
            $org->setZipcode($model->zipcode);
            $org->setHouseNumber($model->house_number);
            $org->setExpectedVaccinations($model->expected_vaccinations);
            $org->setCreatedAt($model->created_at);
            $org->setKvkInfo($model->kvk_info);
            $org->setBagInfo($model->bag_info);
            $physician->addOrganisation($org);
        }
    }

    /**
     * @param Physician $physician
     * @param PhysicianRequest $request
     * @throws \GuzzleHttp\Exception\GuzzleException
     */
    protected function addCustomOrganisation(Physician $physician, PhysicianRequest $request): void
    {
        $org = new OrganisationDto();
        $org->setPracticeName($request->get('practice_name', ''));
        $org->setCommerceNumber($request->get('commerce_number', ''));
        $org->setZipcode($request->get('zipcode', ''));
        $org->setHouseNumber($request->get('house_number', ''));
        $org->setPracticePhone($request->get('practice_phone', ''));

        // Add BAG result for address
        $bagResult = $this->bagService->query($request->get('zipcode') . " " . $request->get('house_number'));
        if (!is_null($bagResult)) {
            $org->setBagInfo($bagResult['_embedded']['zoekresultaten'][0] ?? []);
        }

        // Add KVK when commerce number is given
        if ($request->get('commerce_number', '') != "") {
            $kvkResult = $this->kvkService->getProfile($request->get('commerce_number'), true);
            if (!is_null($kvkResult)) {
                $org->setKvkInfo($kvkResult);
            }
        }

        $physician->addOrganisation($org);
    }

    /**
     * Find a given organisation based on the OTP code
     *
     * @param string $otpCode
     * @return H7Organisation|null
     */
    protected function getOrganisationFromOtp(string $otpCode): ?H7Organisation
    {
        foreach (Otp::all() as $otp) {
            if ($this->hmacService->verifyHmac($otpCode, $otp->otp_hash)) {
                $ret = H7Organisation::find($otp->organisation_id);

                return ($ret instanceof H7Organisation) ? $ret : null;
            }
        }

        return null;
    }
}
