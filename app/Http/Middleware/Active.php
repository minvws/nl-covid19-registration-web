<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use MinVWS\Logging\Laravel\Events\Logging\UserLoginLogEvent;
use MinVWS\Logging\Laravel\LogService;

/**
 * Class Active
 *
 * Middleware that will decline non-active users from requesting pages
 *
 * @package App\Http\Middleware
 * @author jthijssen@noxlogic.nl
 */
class Active
{
    protected LogService $logService;

    public function __construct(LogService $logService)
    {
        $this->logService = $logService;
    }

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
            if ($user->active) {
                return $next($request);
            }
        }

        /** @var User|null $user */
        $user = Auth::user();
        Log::alert('Non-active user attempting usage', [
            'user_id' => $user?->id,
            'ip_address' => request()->ip()
        ]);

        $this->logService->log(new UserLoginLogEvent(
            actor: $user,
            data: [
                'user_id' => $user?->id,
                'created_by' => $user?->created_by,
                'organisation_id' => $user?->organisation_id,
            ],
            piiData: [
                'user_ip' => request()->ip(),
                'user_email' => $user?->email,
            ],
            failed: true,
            source: config('app.name'),
            failedReason: "inactive"
        ));

        abort(424, 'Access denied');
    }
}
