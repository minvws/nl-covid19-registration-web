<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

/**
 * Class UserCanCreateNotifications
 *
 * Middleware that will only allow specific users to create notifications
 *
 * @package App\Http\Middleware
 * @author rick@rl-webdiensten.nl
 */
class UserCanCreateNotifications
{
    /**
     * Handle an incoming request.
     *
     * @param Request $request
     * @param Closure $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next): mixed
    {
        if (!Auth::check()) {
            $this->accessDenied('User is not signed in');
        }

        /** @var User $user */
        $user = Auth::user();
        if (!$user->canCreateNotifications()) {
            $this->accessDenied('Non notification user visiting general notification route', $user);
        }

        return $next($request);
    }

    /**
     * @param string $message
     * @param User|null $user
     */
    private function accessDenied(string $message, ?User $user = null): void
    {
        Log::alert($message, [
            'user_id' => $user?->id,
            'ip_address' => request()->ip()
        ]);
        abort(403, 'Access denied');
    }
}
