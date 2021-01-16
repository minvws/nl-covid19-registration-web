<?php

namespace App\Http\Middleware;

use App\Http\Controllers\UziController;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

/**
 * Class Requires2FA
 *
 * @package App\Http\Middleware
 * @author annejan@noprotocol.nl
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
            if ($user->two_factor_secret !== null || UziController::getUserFromUzi($request)->id === $user->id) {
                return $next($request);
            }
        }
        $user = Auth::user();
        Log::alert('User without 2FA attempting usage', [
            'user_id' => $user === null ? null : $user->id,
            'ip_address' => request()->ip()
        ]);
        abort(403, 'Access denied');
    }
}
