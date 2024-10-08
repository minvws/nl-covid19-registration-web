<?php

declare(strict_types=1);

namespace App\Services;

use App\LogEvents\AccountRequestEvent;
use App\Mail\ForgotPassword;
use App\Models\AccountJob;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Laravel\Fortify\Contracts\TwoFactorAuthenticationProvider;
use MinVWS\Logging\Laravel\Events\Logging\AdminPasswordResetLogEvent;
use MinVWS\Logging\Laravel\LogService;

class ForgotPasswordService
{
    /**
     * @param \MinVWS\Logging\Laravel\LogService $logService
     */
    public function __construct(
        protected LogService $logService,
        protected TwoFactorAuthenticationProvider $provider
    ) {
    }

    public function sendPasswordResetByEmail(string $email): void
    {
        Log::info("Attempted to reset password by email using email address: " . $email);
        $user = User::where("email", $email)->first();

        if (!$user) {
            Log::info("Attempted to reset password using unknown email: " . $email);
            return;
        }

        Password::sendResetLink(['email' => $email], function ($user, $token) {
            Mail::to($user)->send(new ForgotPassword($user, $token));
        });

        /** @var User|null $loggedInUser */
        $loggedInUser = Auth::user();

        $this->logPasswordReset($user, $loggedInUser);
    }

    protected function logPasswordReset(User $user, ?User $loggedInUser): void
    {
        $event = (new AdminPasswordResetLogEvent())
            ->asUpdate()
            ->withTarget($user)
            ->withSource('inge3')
            ->withData(['user_id' => $user->id]);

        if ($loggedInUser) {
            $event = $event->withActor($loggedInUser);
        }

        $this->logService->log($event);
    }

    public function emailAndTokenCombinationIsValid(string $email, string $token): bool
    {
        /** @var ?User $user */
        $user = User::where("email", $email)->first();

        if (($user !== null) && ! Password::tokenExists($user, $token)) {
            return false;
        }

        return true;
    }

    public function resetTwoFactorSecret(User $user): User
    {
        $user->forceFill([
            'two_factor_secret' => encrypt($this->provider->generateSecretKey()),
            'two_factor_recovery_codes' => null,
        ])->save();

        return $user;
    }

    public function resetPasswordByToken(
        string $email,
        string $token,
        string $password,
        string $passwordConfirmation
    ): void {
        Password::reset([
            'email' => $email,
            'password' => $password,
            'password_confirmation' => $passwordConfirmation,
            'token' => $token
        ], function ($user, $password) {
            $user->forceFill([
                'password' => Hash::make($password)
            ])->setRememberToken(Str::random(60));

            $user->save();

            /** @var User|null $loggedInUser */
            $loggedInUser = Auth::user();
            $this->logPasswordReset($user, $loggedInUser);
        });
    }

    /**
     * @param Request $request
     * @throws \Exception
     */
    public function resetAdminPasswordFromRequest(Request $request): void
    {
        Log::info("Attempted to reset administrator password using email: " . $request->email);
        $user = User::where("email", $request->email)->first();

        if (!$user || !$user->is_admin) {
            Log::info("Attempted to reset administrator password using unknown email: " . $request->email);

            // Unable to find user, but don't reveal user information to the public frontend
            // Otherwise this form might be used to guess user credentials
            return;
        }

        // Only allow a single open request for each user
        $jobCount = AccountJob::where("email", $request->email)->whereNull("resolved_at")->count();
        if ($jobCount > 0) {
            // Dont reveal that the user exists. Give same success message as first reset request
            return;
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
    }
}
