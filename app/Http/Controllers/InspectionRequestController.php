<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Exceptions\InspectionRequestCreationException;
use App\Http\Requests\InspectionRequestMarkReadRequest;
use App\Http\Requests\InspectionRequestStoreRequest;
use App\Models\InspectionRequest;
use App\Models\User;
use App\Models\VaccineBatch;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Throwable;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

/**
 * Class InspectionRequestController
 *
 * @author Pauline Vos <info@pauline-vos.nl>
 * @package App\Http\Controllers
 */
final class InspectionRequestController extends BaseController
{
    public const INSPECTION_REQUESTS = 'inspection-requests';

    /**
     * @return View|Factory
     */
    public function create()
    {
        return view(
            self::INSPECTION_REQUESTS . '/create',
            [
                "vaccineProductNames" => VaccineBatch::distinct()->pluck('product_name'),
                "vaccinationBatches" => VaccineBatch::all()
            ]
        );
    }

    /**
     * @return View|Factory
     */
    public function index()
    {
        /** @var User $user */
        $user = Auth::user();

        return view(self::INSPECTION_REQUESTS . '/index', [
            "requests" => InspectionRequest::where('requester', $user->email)
            ->where("resolved", false)->get()
        ]);
    }

    /**
     * @return View|Factory|RedirectResponse
     */
    public function view(string $uuid)
    {
        /** @var User $user */
        $user = Auth::user();

        $inspectionRequest = InspectionRequest::where("id", $uuid)->first();
        if (!$inspectionRequest || $user->email != $inspectionRequest->requester) {
            return redirect()->route(config('routes.inspection-requests') . '.index')
            ->with('error', __('Inspection request not found.'));
        }

        return view(self::INSPECTION_REQUESTS . '/view', [
            "request" => $inspectionRequest
        ]);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function fetch(Request $request, string $uuid): JsonResponse
    {
        /** @var string $pubKey */
        $pubKey = $request->header('X-PUBKEY');

        /** @var User $user */
        $user = Auth::user();

        $inspectionRequest = InspectionRequest::where('id', $uuid)->first();

        // Security: only the requester should be allowed to view the inspection requests using this endpoint
        if (!$inspectionRequest || $user->email != $inspectionRequest->requester || !$pubKey) {
            return response()->json(['success' => false]);
        }

        $out = $inspectionRequest->getLocalizedEncryptedResponse($pubKey);

        return response()->json(['response' => $out, 'success' => true]);
    }

    /**
     * @return RedirectResponse
     */
    public function markRead(InspectionRequestMarkReadRequest $request, string $uuid)
    {
        $inspectionRequest = InspectionRequest::where('id', $uuid)->first();
        if (!$inspectionRequest) {
            return redirect()->route(config('routes.inspection-requests') . '.index');
        }

        $inspectionRequest->resolved = true;
        $inspectionRequest->read_at = now();
        $inspectionRequest->save();

        return redirect()->route(config('routes.inspection-requests') . '.index');
    }

    /**
     * @param InspectionRequestStoreRequest  $request
     * @return \Illuminate\Http\RedirectResponse
     * @throws InspectionRequestCreationException
     */
    public function store(InspectionRequestStoreRequest $request): RedirectResponse
    {
        try {
            InspectionRequest::create([
                'public_key'   => base64_encode(config('crypto.inspections_public_key')),
                "registration" => $request->encodeFilterData(),
            ]);
        } catch (Throwable $e) {
            throw InspectionRequestCreationException::fromPrevious($e);
        }

        return redirect()->route(config('routes.inspection-requests') . '.index')
            ->with('success', __('Inspection request filed.'));
    }
}
