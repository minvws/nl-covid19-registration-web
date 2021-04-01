<?php

namespace App\Http\Controllers;

use App\Services\UziService;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use MinVWS\PUZI\Exceptions\UziException;

/**
 * Class UziController.
 *
 * For reference please read
 * https://www.zorgcsp.nl/documents/RK1%20CPS%20UZI-register%20V10.2%20ENG.pdf
 *
 * @package App\Http\Controllers
 * @author annejan@noprotocol.nl
 */
class UziController extends BrbaController
{

    /** @var UziService */
    protected $uziService;

    /**
     * UziController constructor.
     *
     * @param UziService $uziService
     */
    public function __construct(UziService $uziService)
    {
        $this->uziService = $uziService;
    }

    /**
     * @return Application|Factory|View
     */
    public function index()
    {
        return view('uzi.login');
    }

    /**
     * @param Request $request
     * @return RedirectResponse
     */
    public function login(Request $request): RedirectResponse
    {
        try {
            $user = $this->uziService->getUserFromUzi($request);
        } catch (UziException $exception) {
            abort(403, __($exception->getMessage()));
        }
        auth()->login($user);

        return redirect()->route(config('routes.vaccinations') . '.create')
            ->with('success', __('Logged in successfully'));
    }
}
