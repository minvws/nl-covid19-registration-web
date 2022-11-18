<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Models\User;
use Illuminate\Auth\Events\Failed;
use Illuminate\Support\Facades\Log;
use MinVWS\Logging\Laravel\Events\Logging\UserLoginLogEvent;
use MinVWS\Logging\Laravel\LogService;

/**
 * Class LogFailedLoginAttempt
 *
 * Listener that will log any failed login attempts
 *
 * @author annejan@noprotocol.nl
 * @package App\Listeners
 */
class LogFailedLoginAttempt
{
    protected LogService $logService;

    public function __construct(LogService $logService)
    {
        $this->logService = $logService;
    }

    public function handle(Failed $event): void
    {
        // Possible user that is trying to login
        $user = $this->getLoginUser($event);

        /** @var User|null $user */
        Log::alert('Failed login attempt', [
            'user_id' => $user?->id,
            'email' => $event->credentials['email'],
            'ip_address' => request()->ip()
        ]);

        $this->logService->log(new UserLoginLogEvent(
            actor: null,
            data: [
                'user_id' => $user?->id,
                'user_is_admin' => $user?->is_admin,
                'user_email' => $user?->email ?? $event->credentials['email'],
                'partial_password_hash' => substr(hash("sha256", $event->credentials['password']), 0, 16),
            ],
            failed: true,
            source: config('app.name'),
            failedReason: $user?->id ? 'invalid_password' : 'invalid_email',
        ));
    }

    protected function getLoginUser(Failed $event): ?User
    {
        /** @var User|null $user */
        $user = $event->user;
        if (!is_null($user)) {
            return $user;
        }

        $user = User::whereEmail($event->credentials['email'])->first();
        if (!is_null($user)) {
            return $user;
        }

        return null;
    }
}
