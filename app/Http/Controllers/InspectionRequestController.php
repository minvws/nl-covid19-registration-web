<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Exceptions\InspectionRequestCreationException;
use App\Http\Requests\InspectionRequestStoreRequest;
use App\Models\InspectionRequest;
use App\Models\User;
use App\Models\VaccineBatch;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Throwable;
use Illuminate\Support\Facades\Auth;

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
            "requests" => InspectionRequest::where('requester', $user->email)->whereNotNull('response')->get(),
        ]);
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
                "request" => $request->encodeFilterData(),
            ]);
        } catch (Throwable $e) {
            throw InspectionRequestCreationException::fromPrevious($e);
        }

        return redirect()->route(config('routes.inspection-requests') . '.create')
            ->with('success', __('Inspection request filed.'));
    }
}
