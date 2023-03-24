<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\LogEvents\AccountCreateEvent;
use App\LogEvents\AccountPasswordChangeEvent;
use App\LogEvents\AccountRequestEvent;
use Log;
use Exception;
use App\Actions\Fortify\PasswordValidationRules;
use App\Http\Requests\UserEditRequest;
use App\Http\Requests\UserStoreRequest;
use App\Models\AccountJob;
use App\Models\User;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Contracts\TwoFactorAuthenticationProvider;
use Minvws\HorseBattery\PasswordGenerator;
use MinVWS\Logging\Laravel\Events\Logging\AccountChangeLogEvent;
use MinVWS\Logging\Laravel\Events\Logging\ActivateAccountLogEvent;
use MinVWS\Logging\Laravel\LogService;

/**
 * Class UserController.
 *
 * @package App\Http\Controllers
 * @author annejan@noprotocol.nl
 */
class UserController extends BaseController
{
    use PasswordValidationRules;

    protected TwoFactorAuthenticationProvider $provider;
    protected LogService $logService;
    protected PasswordGenerator $passwordGenerator;

    public function __construct(
        TwoFactorAuthenticationProvider $provider,
        LogService $logService,
        PasswordGenerator $passwordGenerator
    ) {
        $this->provider = $provider;
        $this->logService = $logService;
        $this->passwordGenerator = $passwordGenerator;
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return View|Factory
     */
    public function create(Request $request)
    {
        /** @var User $user */
        $user = Auth::User();

        /** @var User $activeUsers */
        $activeUsers = $user->users()->whereActive(true);
        $activeUsersBuilder = $activeUsers->sortable();

        /** @var string|null $activeUsersFilter */
        $activeUsersFilter = $request->get('active_users_filter');
        if (!is_null($activeUsersFilter)) {
            $activeUsersBuilder
                ->whereRaw('LOWER(users.email) LIKE ? ', ['%' . strtolower($activeUsersFilter) . '%']);
        }

        /** @var User $inactiveUsers */
        $inactiveUsers = $user->users()->whereActive(false);
        $inactiveUsersBuilder = $inactiveUsers->sortable();

        /** @var string|null $inactiveUsersFilter */
        $inactiveUsersFilter = $request->get('inactive_users_filter');
        if (!is_null($inactiveUsersFilter)) {
            $inactiveUsersBuilder
                ->whereRaw('LOWER(users.email) LIKE ? ', ['%' . strtolower($inactiveUsersFilter) . '%']);
        }

        return view('users.create')
            ->with(
                'activeUsers',
                $activeUsersBuilder->get()
            )
            ->with(
                'inactiveUsers',
                $inactiveUsersBuilder->get()
            );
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
        $password = $this->passwordGenerator->generate();
        $user = User::create([
            'name' => $request->name,
            'email' => strtolower($request->email),
            'password' => Hash::make($password),
        ]);
        $this->set2Fa($user);
        Session::put('fresh2fa', true);

        /** @var User $loggedInUser */
        $loggedInUser = Auth::user();

        /** @var User $user */
        $this->logService->log((new AccountCreateEvent())
            ->asCreate()
            ->withActor($loggedInUser)
            ->withTarget($user)
            ->withSource(config('app.name'))
            ->withData([
                'user_id' => $user->id,
                'organisation_id' => $user->organisation_id,
                'created_by' => $user->created_by,
            ])
            ->withPiiData([
                'email' => $user->email,
                'ip' => $request->ip(),
            ]));

        return redirect()->route('users.edit', $user)
            ->with('password', $password)
            ->with('success', __('User registered.'));
    }

    /**
     * Toggle user active/inactive. Only allowed for users that are created by the logged in admins
     *
     * @param User $user
     * @return RedirectResponse
     */
    public function toggleActive(User $user): RedirectResponse
    {
        /** @var User $loggedInUser */
        $loggedInUser = Auth::User();

        /** @var User $user */
        $user = $loggedInUser->users()->findOrFail($user->id);
        $user->active = !$user->active;
        $user->save();

        // Deactivate all underlying users if this user is an admin
        if (!$user->active && $user->is_admin) {
            foreach ($user->createdUsers()->where('active', true)->get() as $createdUser) {
                /** @var User $createdUser */
                $createdUser->active = false;
                $createdUser->save();
            }
        }

        $msg = $user->active ? 'User set to active' : 'User set to inactive';

        $this->logService->log((new ActivateAccountLogEvent())
            ->asExecute()
            ->withActor($loggedInUser)
            ->withTarget($user)
            ->withSource(config('app.name'))
            ->withEventCode(AccountChangeLogEvent::EVENTCODE_ACTIVE)
            ->withData([
                'user_id' => $user->id,
                'active' => $user->active,
            ]));

        return redirect()->route('users.create')
            ->with('success', __($msg));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  User $user
     * @return View|Factory|RedirectResponse
     */
    public function edit(User $user)
    {
        /** @var User $loggedInUser */
        $loggedInUser = Auth::User();

        /** @var User $user */
        $user = $loggedInUser->users()->findOrFail($user->id);

        return view('users.edit')
            ->with('user', $user);
    }

    /**
     * Regenerate password for users that are not yet onboarded so the registration flow can continue.
     *
     * @param User $user
     * @return View|Factory|RedirectResponse
     * @throws Exception
     */
    public function regenerate(User $user)
    {
        /** @var User $loggedInUser */
        $loggedInUser = Auth::User();

        /** @var User $user */
        $user = $loggedInUser->users()->findOrFail($user->id);

        // Generate new password
        $password = $this->passwordGenerator->generate();
        $user->password = Hash::make($password);
        $user->save();

        return redirect()->route('users.edit', $user)
            ->with('password', $password)
            ->with('success', __('Password regenerated'));
    }

    /**
     * @param Request $request
     * @return RedirectResponse|Redirector
     * @throws ValidationException
     */
    public function closeAccount(Request $request): RedirectResponse
    {
        /** @var User|null $user */
        $user = Auth::User();
        if (is_null($user)) {
            return redirect("/");
        }

        $input = $request->all();
        Validator::make($input, [
            'close_password_confirmation' => ['required', 'string'],
            'email_confirmation' => ['required', 'email'],
            'confirm' => ['required']
        ])->after(function ($validator) use ($user, $input) {
            if (! Hash::check($input['close_password_confirmation'] ?? '', $user->password)) {
                $validator->errors()->add(
                    'close_password_confirmation',
                    __('The provided password does not match your current password.')
                );
            }
            if ($user->email !== $input['email_confirmation']) {
                $validator->errors()->add(
                    'email_confirmation',
                    __('The provided email does not match your email')
                );
            }
        })->validate();

        if (
            AccountJob::where("email", $user->email)
            ->where("resolved_at", null)->first()
        ) {
            return redirect("/user/profile")
                ->with("error", __("Close account requested already"));
        }

        if (
            $user->organisation &&
            $user->users()
                ->whereActive(true)
                ->exists() &&
            $user->organisation->users()
                ->whereIsAdmin(true)
                ->whereActive(true)
                ->whereNotIn("id", [$user->id])
                ->doesntExist()
        ) {
            return redirect()->route('user-profile-information.update')
                ->with("error", __("You cannot close your account because you have active registrants"));
        }

        if (
            $user->hasUnresolvedNotifications()
        ) {
            return redirect()->route('user-profile-information.update')
                ->with(
                    "error",
                    __("You cannot close your account until you have resolved all outstanding notifications")
                );
        }

        AccountJob::create([
            "email" => $user->email,
            "user_table" => $user->is_admin ? "administrators" : "registrants",
            "job_type" => "deactivate"
        ]);

        /** @var User $loggedInUser */
        $loggedInUser = Auth::user();

        $this->logService->log((new AccountRequestEvent())
            ->asExecute()
            ->withActor($loggedInUser)
            ->withTarget($user)
            ->withSource(config('app.name'))
            ->withData([
                'user_id' => $user->id,
                "user_table" => $user->is_admin ? "administrators" : "registrants",
                "job_type" => "deactivate"
            ])
            ->withPiiData([
                'email' => $user->email,
            ]));

        return redirect("/user/profile")
            ->with("success", __("Account close request submitted"));
    }

    /**
     * @param Request $request
     * @return RedirectResponse|Redirector
     * @throws ValidationException
     */
    public function changePassword(Request $request): RedirectResponse
    {
        $user = Auth::User();
        if (is_null($user)) {
            return redirect("/");
        }

        if (! $user->canChangePassword()) {
            return redirect("/");
        }

        $input = $request->all();
        Validator::make($input, [
            'current_password' => ['required', 'string'],
            'password' => $this->passwordRules(),
        ])->after(function ($validator) use ($user, $input) {
            if (! Hash::check($input['current_password'], $user->password)) {
                $validator->errors()->add(
                    'current_password',
                    __('The provided password does not match your current password.')
                );
            } elseif ($input['current_password'] === $input['password']) {
                $validator->errors()->add('password', __('The chosen password is identical to the current password.'));
            } elseif ($input['password_confirmation'] !== $input['password']) {
                $validator->errors()->add(
                    'password_confirmation',
                    __('The password confirmation does not match the password.')
                );
            }
        })->validate();

        $user->forceFill([
            'password' => Hash::make($input['password']),
            'password_updated_at' => now(),
        ])->save();

        /** @var User $loggedinUser */
        $loggedinUser = Auth::user();

        /** @var User $user */
        $this->logService->log((new AccountPasswordChangeEvent())
            ->asUpdate()
            ->withActor($loggedinUser)
            ->withTarget($user)
            ->withSource(config('app.name'))
            ->withData([
                'user_id' => $user->id
            ]));

        return redirect("/");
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
        /** @var User $loggedInUser */
        $loggedInUser = Auth::User();
        /** @var User $user */
        $user = $loggedInUser->users()->findOrFail($user->id);
        if ($user->two_factor_secret === null) {
            $this->set2Fa($user);
            return redirect()->route('users.create');
        }

        if ($this->provider->verify(decrypt($user->two_factor_secret), $request->code)) {
            $user->onboarded = true;
            $user->save();
            Session::remove('fresh2fa');
            return redirect()->route('users.create')
                ->with('success', __('User onboarded.'));
        }

        // given 2fa code is invalid
        return redirect()->route('users.edit', $user)
            ->withErrors(['code' => __('Code invalid')]);
    }

    /**
     * @param User $user
     * @return Application|Factory|View
     */
    public function reset2FA(User $user)
    {
        /** @var User $loggedInUser */
        $loggedInUser = Auth::User();

        /** @var User $user */
        $user = $loggedInUser->users()->findOrFail($user->id);
        $user->forceFill([
            'onboarded' => true,
            'active' => true,
            'two_factor_secret' => encrypt($this->provider->generateSecretKey()),
            'two_factor_recovery_codes' => null,
            'password_updated_at' => now(),
        ]);
        $user->save();

        $this->logService->log((new AccountChangeLogEvent())
            ->asExecute()
            ->withActor($loggedInUser)
            ->withTarget($user)
            ->withSource(config('app.name'))
            ->withEventCode(AccountChangeLogEvent::EVENTCODE_RESET)
            ->withData([
                'user_id' => $user->id,
                '2fa_reset' => true,
            ]));

        Session::put('fresh2fa', true);

        return view('users.edit')
            ->with('user', $user);
    }

    /**
     * @param User $user
     * @return RedirectResponse
     */
    public function deleteSession(User $user)
    {
        /** @var User $loggedInUser */
        $loggedInUser = Auth::User();

        /** @var User $user */
        $user = $loggedInUser->users()->findOrFail($user->id);
        DB::table(config('session.table', 'sessions'))
            ->where('user_id', $user->getAuthIdentifier())
            ->delete();

        return redirect()->route('users.create')
            ->with('success', __('Session deleted'));
    }

    /**
     * @param User $user
     * @return Application|Factory|View
     * @throws Exception
     */
    public function resetPassword(User $user)
    {
        /** @var User $loggedInUser */
        $loggedInUser = Auth::User();

        /** @var User $user */
        $user = $loggedInUser->users()->findOrFail($user->id);
        $password = $this->passwordGenerator->generate();
        $user->password = Hash::make($password);
        $user->onboarded = false;
        $user->save();

        $this->logService->log((new AccountChangeLogEvent())
            ->asExecute()
            ->withActor($loggedInUser)
            ->withTarget($user)
            ->withSource(config('app.name'))
            ->withEventCode(AccountChangeLogEvent::EVENTCODE_RESET)
            ->withData([
                'user_id' => $user->id,
                'password_reset' => true,
            ]));

        Session::put('password', $password);

        return view('users.edit')
            ->with('user', $user);
    }

    /**
     * @param Request $request
     * @return RedirectResponse
     * @throws Exception
     */
    public function resetAdminPasswordFromRequest(Request $request): RedirectResponse
    {
        Log::info("Attempted to reset administrator password using email: " . $request->email);
        $user = User::where("email", $request->email)->first();

        if (!$user || !$user->is_admin) {
            Log::info("Attempted to reset administrator password using unknown email: " . $request->email);

            // Unable to find user, but don't reveal user information to the public frontend
            // Otherwise this form might be used to guess user credentials
            return redirect()->route("login")
                ->with('success', __('Password request sent if user is valid'));
        }

        // Only allow a single open request for each user
        $jobCount = AccountJob::where("email", $request->email)->whereNull("resolved_at")->count();
        if ($jobCount > 0) {
            // Dont reveal that the user exists. Give same success message as first reset request
            return redirect()->route("login")
                ->with('success', __('Password request sent if user is valid'));
        }

        // Create a new account job to request a password change from backend_db worker
        AccountJob::create([
            "email" => $user->email,
            "user_table" => "administrators",
            "job_type" => "reset_credentials"
        ]);
        Log::info("Created new account job to request password change");

        $this->logService->log((new AccountRequestEvent())
            ->asExecute()
            ->withActor($user)
            ->withTarget($user)
            ->withSource(config('app.name'))
            ->withData([
                'user_id' => $user->id,
                "user_table" => "administrators",
                "job_type" => "reset_credentials"
            ])
            ->withPiiData([
                'email' => $user->email,
            ]));


        return redirect()->route("login")
            ->with('success', __('Password request sent if user is valid'));
    }

    /**
     * @return Application|Factory|View
     */
    public function getAdminPasswordForm()
    {
        return view('users.reset');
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
