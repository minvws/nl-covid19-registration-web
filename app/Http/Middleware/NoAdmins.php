<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

/**
 * Class NoAdmins
 *
 * Middleware that will allow regular users only
 *
 * @package App\Http\Middleware
 * @author annejan@noprotocol.nl
 */
class NoAdmins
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
        if (Auth::check()) {
            /** @var User $user */
            $user = Auth::user();
            if (!$user->is_admin) {
                return $next($request);
            }
        }
        $user = Auth::user();
        Log::alert('Admin user visiting registrar route', [
            'user_id' => $user === null ? null : $user->id,
            'ip_address' => request()->ip()
        ]);
        abort(403, 'Access denied');
    }
}
