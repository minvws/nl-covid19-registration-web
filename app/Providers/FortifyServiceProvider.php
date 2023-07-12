<?php

declare(strict_types=1);

namespace App\Providers;

use App\Actions\Fortify\CreateNewUser;
use App\Actions\Fortify\ResetUserPassword;
use App\Actions\Fortify\UpdateUserPassword;
use App\Actions\Fortify\UpdateUserProfileInformation;
use App\Http\Responses\FailedTwoFactorLoginResponse;
use App\Http\Responses\LoginResponse;
use App\Models\LoginActivity;
use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\ServiceProvider;
use Laravel\Fortify\Contracts\FailedTwoFactorLoginResponse as FailedTwoFactorLoginResponseContract;
use Laravel\Fortify\Contracts\TwoFactorAuthenticationProvider as TwoFactorAuthenticationProviderContract;
use Laravel\Fortify\Fortify;
use Laravel\Fortify\Contracts\TwoFactorLoginResponse as TwoFactorLoginResponseContract;
use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

/**
 * Class FortifyServiceProvider.
 *
 * @package App\Providers
 * @author annejan@noprotocol.nl
 */
class FortifyServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register(): void
    {
        if (config('app.mode') === 'BRBA-SIGNUP') {
            Fortify::ignoreRoutes();
        }
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot(): void
    {
        Fortify::loginView('auth.login');
        if (config('app.mode') === 'ZKVI') {
            Fortify::loginView('auth.login-zkvi');
        }
        Fortify::twoFactorChallengeView('auth.two-factor-challenge');

        $this->app->singleton(
            TwoFactorAuthenticationProviderContract::class,
            TwoFactorAuthenticationProvider::class
        );
        Fortify::createUsersUsing(CreateNewUser::class);
        Fortify::updateUserProfileInformationUsing(UpdateUserProfileInformation::class);
        Fortify::updateUserPasswordsUsing(UpdateUserPassword::class);
        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);

        // Login with lowercase email
        Fortify::authenticateUsing(function (Request $request) {
            $user = User::where('email', strtolower($request->email))->first();
            if (
                $user &&
                Hash::check($request->password, $user->password)
            ) {
                LoginActivity::createForUser($user, LoginActivity::FROM_USERNAME_PASSWORD);
                Session::put('login_method', LoginActivity::FROM_USERNAME_PASSWORD);
                return $user;
            }
        });

        $this->app->singleton(
            FailedTwoFactorLoginResponseContract::class,
            FailedTwoFactorLoginResponse::class
        );

        $this->app->singleton(
            TwoFactorLoginResponseContract::class,
            LoginResponse::class
        );
        $this->app->singleton(
            LoginResponseContract::class,
            LoginResponse::class
        );

        $this->setRateLimiters();
    }

    protected function setRateLimiters(): void
    {
        RateLimiter::for('login', function (Request $request) {
            if (config('rate-limit.web.enabled', true) !== true) {
                return Limit::none();
            }

            $email = (string) $request->email;

            return Limit::perMinute(config('rate-limit.web.login_requests_per_minute', 5))
                ->by($email . $request->ip());
        });

        RateLimiter::for('two-factor', function (Request $request) {
            if (config('rate-limit.web.enabled', true) !== true) {
                return Limit::none();
            }

            return Limit::perMinute(config('rate-limit.web.two_factor_requests_per_minute', 5))
                ->by($request->session()->get('login.id'));
        });
    }
}
