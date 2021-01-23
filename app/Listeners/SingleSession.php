<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SingleSession
{
    /** @var bool  When true, it will allow multiple sessions for admin users. For testing purposes only */
    protected $allowMultiAdminSessions = false;

    /**
     * @param bool $allowMultiAdminSessions
     */
    public function __construct(bool $allowMultiAdminSessions)
    {
        $this->allowMultiAdminSessions = $allowMultiAdminSessions;
    }

    /**
     * Handle the event.
     *
     * @param  \Illuminate\Auth\Events\Login $event
     * @return void
     */
    public function handle(Login $event)
    {
        if (config('session.driver') !== 'database') {
            return;
        }

        $user = Auth::user();
        if (is_null($user)) {
            return;
        }

        if ($this->allowMultiAdminSessions && $user->is_admin) {
            // Don't remove admins if we allow multiple sessions
            return;
        }

        DB::table(config('session.table', 'sessions'))
            ->where('user_id', $user->getAuthIdentifier())
            ->where('id', '!=', request()->session()->getId())
            ->delete();
    }
}
