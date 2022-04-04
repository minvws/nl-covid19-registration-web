<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

/**
 * Class AuditorsOnly
 *
 * Middleware that will only allow auditor users only
 *
 * @package App\Http\Middleware
 * @author jthijssen@noxlogic.nl
 */
class AuditorsOnly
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
            if ($user->is_auditor) {
                return $next($request);
            }
        }
        $user = Auth::user();
        Log::alert('Non auditor user visiting auditor route', [
            'user_id' => $user === null ? null : $user->id,
            'ip_address' => request()->ip()
        ]);
        abort(403, 'Access denied');
    }
}
