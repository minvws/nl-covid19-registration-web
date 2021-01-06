<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserEditRequest;
use App\Http\Requests\UserStoreRequest;
use App\Models\User;
use Exception;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Laravel\Fortify\Contracts\TwoFactorAuthenticationProvider;

/**
 * Class UserController.
 *
 * @package App\Http\Controllers
 * @author annejan@noprotocol.nl
 */
class UserController extends Controller
{
    /**
     * The two factor authentication provider.
     *
     * @var TwoFactorAuthenticationProvider
     */
    protected $provider;

    /**
     * Create a new controller instance.
     *
     * @param TwoFactorAuthenticationProvider $provider
     * @return void
     */
    public function __construct(TwoFactorAuthenticationProvider $provider)
    {
        $this->provider = $provider;
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return View|Factory
     */
    public function create()
    {
        return view('users.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param UserStoreRequest $request
     * @return RedirectResponse
     * @throws Exception
     */
    public function store(UserStoreRequest $request): RedirectResponse
    {
        $password = User::password();
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($password),
        ]);
        $this->set2Fa($user);
        return redirect()->route(config('routes.users').'.edit', $user)
            ->with('password', $password)
            ->with('success', __('User registered.'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  User $user
     * @return View|Factory|RedirectResponse
     */
    public function edit(User $user)
    {
        if ($user->onboarded) {
            return redirect()->route(config('routes.users').'.create')
                ->with('success', __('User already onboarded!'));
        }
        return view('users.edit')
            ->with('user', $user);
    }

    /**
     * Regenerate password for users that are not yet onboarded so the registration flow can continue.
     *
     * @param  User $user
     * @return View|Factory|RedirectResponse
     */
    public function regenerate(User $user)
    {
        if ($user->onboarded) {
            return redirect()->route(config('routes.users').'.create')
                ->with('success', __('User already onboarded!'));
        }

        // Generate new password
        $password = User::password();
        $user->password = Hash::make($password);
        $user->save();

        return redirect()->route(config('routes.users').'.edit', $user)
            ->with('password', $password)
            ->with('success', __('Password regenerated'));
    }


    /**
     * Update the specified resource in storage.
     *
     * @param User $user
     * @param UserEditRequest $request
     * @return RedirectResponse
     */
    public function update(User $user, UserEditRequest $request): RedirectResponse
    {
        if ($user->two_factor_secret === null) {
            $this->set2Fa($user);
            return redirect()->route(config('routes.users').'.create');
        }

        if ($this->provider->verify(decrypt($user->two_factor_secret), $request->code)) {
            $user->onboarded = true;
            $user->save();

            return redirect()->route(config('routes.users').'.create')
                ->with('success', __('User onboarded.'));
        }

        // given 2fa code is invalid
        return redirect()->route(config('routes.users').'.edit', $user)
            ->withErrors(['code' => __('Code invalid')]);
    }

    /**
     * @param User $user
     * @return void
     */
    private function set2Fa(User $user)
    {
        $user->forceFill([
            'two_factor_secret' => encrypt($this->provider->generateSecretKey()),
            'two_factor_recovery_codes' => null,
        ])->save();
    }
}
