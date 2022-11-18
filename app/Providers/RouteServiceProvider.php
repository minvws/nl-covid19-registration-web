<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * The path to the "home" route for your application.
     *
     * This is used by Laravel authentication to redirect users after login.
     *
     * @var string
     */
    public const HOME = '/';

    /**
     * Define your route model bindings, pattern filters, etc.
     *
     * @return void
     */
    public function boot(): void
    {
        $this->configureRateLimiting();

        $this->routes(function () {
            Route::middleware('web')
                ->namespace($this->namespace)
                ->group(base_path('routes/default.php'));

            if (config('app.mode') === 'BRBA-SIGNUP') {
                Route::middleware('web')
                    ->namespace($this->namespace)
                    ->name('signup.')
                    ->group(base_path('routes/signup.php'));
            }

            if (config('app.mode') === 'BRBA' || config('app.mode') === 'ZKVI') {
                Route::middleware('web')
                    ->namespace($this->namespace)
                    ->group(base_path('routes/web.php'));

                Route::middleware(['logged-in', 'feature-flag'])
                    ->namespace($this->namespace)
                    ->group(base_path('routes/web/vaccinations.php'));

                Route::middleware(['logged-in', 'feature-flag'])
                    ->namespace($this->namespace)
                    ->group(base_path('routes/web/dossier.php'));
            }

            Route::prefix('api')
                ->name('api.')
                ->middleware('api')
                ->namespace($this->namespace)
                ->group(base_path('routes/api.php'));

            if (config('m2m.enabled')) {
                Route::middleware('m2m')
                    ->namespace($this->namespace)
                    ->group(base_path('routes/m2m.php'));
            }
        });
    }

    /**
     * Configure the rate limiters for the application.
     *
     * @return void
     */
    protected function configureRateLimiting(): void
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by(optional($request->user())->id ?: $request->ip());
        });

        RateLimiter::for('web', function (Request $request) {
            if (config('rate-limit.web.enabled', true) !== true) {
                return Limit::none();
            }
            return Limit::perMinute(config('rate-limit.web.requests_per_minute', 60))
                ->by(optional($request->user())->id ?: $request->ip());
        });
    }
}
