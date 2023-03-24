<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\UziWhitelistRequest;
use App\LogEvents\UziWhitelistActiveLogEvent;
use App\LogEvents\UziWhitelistCreateLogEvent;
use App\Models\User;
use App\Models\UziWhitelist;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use MinVWS\Logging\Laravel\LogService;

class UziWhitelistController extends BaseController
{
    protected LogService $logService;

    public function __construct(LogService $logService)
    {
        $this->logService = $logService;
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Application|Factory|View
     */
    public function create()
    {
        /** @var User $user */
        $user = Auth::User();
        return view('uzi-whitelist.create')
            ->with(
                'activeUsers',
                $user->uziWhitelists()->whereActive(true)->orderBy('name')->get()
            )
            ->with(
                'inactiveUsers',
                $user->uziWhitelists()->whereActive(false)->orderBy('name')->get()
            );
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param UziWhitelistRequest $request
     * @return RedirectResponse
     */
    public function store(UziWhitelistRequest $request)
    {
        /** @var User $loggedInUser */
        $loggedInUser = Auth::User();

        $uzi = UziWhitelist::create([
            'name' => $request->name,
            'uzi_number' => $request->uzi_number,
        ]);

        $this->logService->log((new UziWhitelistCreateLogEvent())
            ->asExecute()
            ->withActor($loggedInUser)
            ->withSource(config('app.name'))
            ->withData([
                'name' => $uzi->name,
                'uzi_number' => $uzi->uzi_number,
            ]));

        return redirect()->route('uzi-whitelist.create')
            ->with('success', __('User registered.'));
    }

    /**
     * Toggle UziWhitelist active/inactive.
     * Only allowed for users that are created by the logged in admins
     *
     * @param UziWhitelist $uziWhitelist
     * @return RedirectResponse
     */
    public function toggleActive(UziWhitelist $uziWhitelist): RedirectResponse
    {
        /** @var User $loggedInUser */
        $loggedInUser = Auth::User();

        /** @var UziWhitelist $uziWhitelist */
        $uziWhitelist = $loggedInUser->uziWhitelists()->findOrFail($uziWhitelist->id);
        $uziWhitelist->active = !$uziWhitelist->active;
        $uziWhitelist->save();

        $this->logService->log((new UziWhitelistActiveLogEvent())
            ->asExecute()
            ->withActor($loggedInUser)
            ->withSource(config('app.name'))
            ->withData([
                'uzi_number' => $uziWhitelist->uzi_number,
                'active' => $uziWhitelist->active,
            ]));

        $msg = $uziWhitelist->active ? 'User set to active' : 'User set to inactive';

        return redirect()->route('uzi-whitelist.create')
            ->with('success', __($msg));
    }
}
