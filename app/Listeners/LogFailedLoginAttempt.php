<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Models\User;
use Illuminate\Auth\Events\Failed;
use Illuminate\Support\Facades\Log;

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
    /**
     * Handle the event.
     *
     * @param  Failed  $event
     * @return void
     */
    public function handle(Failed $event)
    {
        /** @var User|null $user */
        $user = $event->user;
        Log::alert('Failed login attempt', [
            'user_id' => $user === null ? null : $user->id,
            'email' => $event->credentials['email'],
            'ip_address' => request()->ip()
        ]);
    }
}
