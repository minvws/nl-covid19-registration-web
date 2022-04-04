<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

/**
 * Class Onboarded
 *
 * Middleware that checks if the user is onboarded
 *
 * @package App\Http\Middleware
 * @author annejan@noprotocol.nl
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
        if (Auth::check()) {
            /** @var User $user */
            $user = Auth::user();
            if ($user->onboarded) {
                return $next($request);
            }
        }
        $user = Auth::user();
        Log::alert('Non-onboarded user attempting usage', [
            'user_id' => $user === null ? null : $user->id,
            'ip_address' => request()->ip()
        ]);
        abort(403, 'Access denied');
    }
}
