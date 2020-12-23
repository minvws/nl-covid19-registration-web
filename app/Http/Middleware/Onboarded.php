<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Class Onboarded
 *
 * @package App\Http\Middleware
 * @author brouwer@annejan.com
 */
class Onboarded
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
            if ($user->onboarded) {
                return $next($request);
            }
        }
        abort(403, 'Access denied');
    }
}
