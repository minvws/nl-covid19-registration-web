<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Class Requires2FA
 *
 * @package App\Http\Middleware
 * @author brouwer@annejan.com
 */
class Requires2FA
{
    /**
     * Handle an incoming request.
     *
     * @param Request $request
     * @param Closure $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        if(Auth::check()) {
            /** @var User $user */
            $user = Auth::user();
            if ($user->two_factor_secret !== null) {
                return $next($request);
            }
        }
        abort(403, 'Access denied');
    }
}
