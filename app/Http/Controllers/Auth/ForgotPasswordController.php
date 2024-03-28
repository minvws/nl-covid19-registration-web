<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\BaseController;
use App\Services\ForgotPasswordService;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use MinVWS\Logging\Laravel\LogService;

class ForgotPasswordController extends BaseController
{
    public function __construct(
        protected LogService $logService,
        protected ForgotPasswordService $forgotPasswordService,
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

        return view('users.reset-password')
            ->with([
                'token' => $request->token,
                'email' => $request->email
            ]);
    }

    public function resetPasswordByToken(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        if (! $this->forgotPasswordService->emailAndTokenCombinationIsValid($request->email, $request->token)) {
            return redirect()->route("login");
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
