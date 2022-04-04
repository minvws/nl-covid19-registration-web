<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

/**
 * Class AdminsOnly
 *
 * Middleware that will only allow admin users only
 *
 * @package App\Http\Middleware
 * @author annejan@noprotocol.nl
 */
class AdminsOnly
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
            if ($user->is_admin) {
                return $next($request);
            }
        }
        $user = Auth::user();
        Log::alert('Non admin user visiting admin route', [
            'user_id' => $user === null ? null : $user->id,
            'ip_address' => request()->ip()
        ]);
        abort(403, 'Access denied');
    }
}
