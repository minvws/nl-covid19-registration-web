<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

/**
 * Class RedirectIfAuthenticated
 *
 * Middleware that will redirect the user to the correct page based on their settings
 *
 * @package App\Http\Middleware
 */
class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param Request $request
     * @param Closure $next
     * @param  string|null  ...$guards
     * @return mixed
     */
    public function handle(Request $request, Closure $next, ...$guards)
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (auth()->guard($guard)->check()) {
                /** @var User $user */
                $user = auth()->user();
                if ($user->password_updated_at != null) {
                    return Redirect::route('home');
                } else {
                    return Redirect::route('profile.show');
                }
            }
        }

        return $next($request);
    }
}
