<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Validator;
use Vaccinations;
use Notifications;
use App\Services\UziPasService;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\ApiRequest;
use App\Rules\VaccinationImportRules;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Requests\ApiResolveNotificationRequest;

/**
 * Class VaccinationApiController.
 *
 * @package App\Http\Controllers
 */
class VaccinationApiController extends BaseController
{
    /** @var UziPasService */
    protected $uziService;

    /**
     * UziController constructor.
     *
     * @param UziPasService $uziService
     */
    public function __construct(UziPasService $uziService)
    {
        $this->uziService = $uziService;
    }

    /**
     * @return JsonResponse
     */
    public function getPubkey()
    {
        return new JsonResponse(['data' => config('crypto.pubkey_client'), 'errors' => []], Response::HTTP_OK);
    }

    /**
     * @return JsonResponse
     * @throws \MinVWS\PUZI\Exceptions\UziException
     */
    public function upload(ApiRequest $request)
    {
        // Validate the vaccinations from the request
        $user = $this->uziService->getUserFromUzi($request);
        $rules = new VaccinationImportRules();
        $validator = Validator::make($request->all(), $rules->getRules());
        if ($validator->fails()) {
            return new JsonResponse(['errors' => $validator->errors()], Response::HTTP_BAD_REQUEST);
        }

        // Telling Auth:check() that this session has received a valid Uzi cert user
        auth()->login($user);

        // Attempt to import the vaccinations
        $errors = Vaccinations::import($request->vaccinations, $user);
        if ($errors) {
            return new JsonResponse(['data' => [], 'errors' => $errors], Response::HTTP_BAD_REQUEST);
        }

        // Everything has been imported successfully
        return new JsonResponse(['data' => [], 'errors' => []], Response::HTTP_OK);
    }

    /**
     * @param ApiRequest $request
     * @return JsonResponse
     * @throws \MinVWS\PUZI\Exceptions\UziException
     */
    public function getNotifications(ApiRequest $request): JsonResponse
    {
        // Fetch all notifications and return them
        /** @var string $pubKey */
        $pubKey = $request->header("X-PUBKEY");
        $notifications = Notifications::fetch(
            $pubKey,
            $this->uziService->getUserFromUzi($request)
        );

        return new JsonResponse([
            'data' => $notifications,
            'errors' => []
        ], Response::HTTP_OK);
    }

    /**
     * @return JsonResponse
     * @throws \MinVWS\PUZI\Exceptions\UziException
     */
    public function markNotificationResolved(ApiResolveNotificationRequest $request)
    {
        // Mark notification as resolved
        Notifications::markResolvedFromRequest($this->uziService->getUserFromUzi($request), $request);
        return new JsonResponse(['data' => [], 'errors' => []], Response::HTTP_OK);
    }
}
