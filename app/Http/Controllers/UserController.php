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
use SodiumException;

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
     * @throws Exception|SodiumException
     */
    public function store(UserStoreRequest $request): RedirectResponse
    {
        $password = $this->password();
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
     * Update the specified resource in storage.
     *
     * @param User $user
     * @param UserEditRequest $request
     * @return RedirectResponse
     */
    public function update(User $user, UserEditRequest $request): RedirectResponse
    {
        if ($user->two_factor_secret !== null && $this->provider->verify(
                decrypt($user->two_factor_secret), $request->code
            )) {
            $user->onboarded = true;
            $user->save();
            return redirect()->route(config('routes.users').'.create')
                ->with('success', __('User onboarded.'));
        }
        if ($user->two_factor_secret === null) {
            $this->set2Fa($user);
        }
        return redirect()->back()
            ->withErrors(['code' => __('Code invalid')]);
    }

    /**
     * Generates a password for newly created user.
     * First 32 bytes of base64 encoded blake2 hash of 256 random bytes.
     *
     * @return string
     * @throws SodiumException|Exception
     */
    private function password(): string
    {
        return substr(
            base64_encode(
                sodium_crypto_generichash(
                    random_bytes(256)
                )
            ), 0, 32);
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
