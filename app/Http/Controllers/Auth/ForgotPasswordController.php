<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\BaseController;
use App\Models\User;
use App\Services\ForgotPasswordService;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Laravel\Fortify\Contracts\TwoFactorAuthenticationProvider;
use MinVWS\Logging\Laravel\LogService;

class ForgotPasswordController extends BaseController
{
    public function __construct(
        protected LogService $logService,
        protected ForgotPasswordService $forgotPasswordService,
        protected TwoFactorAuthenticationProvider $provider,
    ) {
    }

    public function getForgotPasswordForm(): Application|Factory|View
    {
        return view('users.forgot-password');
    }

    public function forgotPasswordFormRequest(Request $request): RedirectResponse
    {
        if (config('feature-flag.password-reset/email')) {
            $this->forgotPasswordService->sendPasswordResetByEmail($request->email);
            return redirect()->route("login")->with(['success' => __('Password reset email sent if user is valid')]);
        }

        $this->forgotPasswordService->resetAdminPasswordFromRequest($request);
        return redirect()->route("login")->with('success', __('Password request sent if user is valid'));
    }

    public function getPasswordResetForm(Request $request): Application|Factory|View|RedirectResponse
    {
        if (! $this->forgotPasswordService->emailAndTokenCombinationIsValid($request->email, $request->token)) {
            return redirect()->route("login")->with(['error' => __('This password reset token is invalid.')]);
        }

        $user = User::whereEmail($request->email)->firstOrFail();

        $this->forgotPasswordService->resetTwoFactorSecret($user);

        return view('users.reset-password')
            ->with([
                'token' => $request->token,
                'email' => $request->email,
                'user' => $user,
            ]);
    }

    public function resetPasswordByToken(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
            'code' => 'required|digits:6',
        ]);

        if (! $this->forgotPasswordService->emailAndTokenCombinationIsValid($request->email, $request->token)) {
            return redirect()->route("login");
        }

        $user = User::whereEmail($request->email)->firstOrFail();

        if (empty($user->two_factor_secret)) {
            return redirect()
                ->route('password.request.token.post', ['token' => $request->token, 'email' => $request->email])
                ->with(['error' => __('User does not have two factor authentication enabled.')])
            ;
        }

        if (!$this->provider->verify(decrypt($user->two_factor_secret), $request->code)) {
            return redirect()
                ->route('password.request.token.post', ['token' => $request->token, 'email' => $request->email])
                ->with(['error' => __('The provided two factor authentication code was invalid.')])
            ;
        }

        $this->forgotPasswordService->resetPasswordByToken(
            $request->email,
            $request->token,
            $request->password,
            $request->password_confirmation,
        );

        return redirect()->route("login")->with(['success' => __('Password has been updated.')]);
    }
}
