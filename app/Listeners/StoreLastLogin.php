<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Models\User;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use MinVWS\Logging\Laravel\Events\Logging\UserLoginLogEvent;
use MinVWS\Logging\Laravel\LogService;

/**
 * Class StoreLastLogin
 *
 * Listener that will update the last login date of a user
 *
 * @package App\Listeners
 * @author jthijssen@noxlogic.nl
 */
class StoreLastLogin
{
    protected LogService $logService;

    public function __construct(LogService $logService)
    {
        $this->logService = $logService;
    }


    /**
     * Handle the event.
     *
     * @param  \Illuminate\Auth\Events\Login $event
     * @return void
     */
    public function handle(Login $event)
    {
        $user = Auth::user();
        if (is_null($user)) {
            return;
        }

        $user->last_login_at = Carbon::Now();
        $user->save();

        /** @var User $user */
        $this->logService->log((new UserLoginLogEvent())
            ->asExecute()
            ->withActor($user)
            ->withSource(config('app.name'))
            ->withData([
                'user_id' => $user->id,
                'user_is_admin' => $user->is_admin,
                'user_has_inactive_admin' => !$user->hasActiveAdmin(),
                'user_email' => $user->email,
                'login_method' => session()->get('login_method', 'unknown')
            ]));
    }
}
