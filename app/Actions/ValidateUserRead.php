<?php

namespace App\Actions;

use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\Gate;

/**
 * Class ValidateUserRead
 * @package App\Actions
 */
class ValidateUserRead
{
    /**
     * Validate that the market can be deleted by the given user.
     *
     * @param User $user
     * @param UserNotification $notification
     * @return void
     * @throws AuthorizationException
     */
    public function validate(User $user, UserNotification $notification)
    {
        Gate::forUser($user)->authorize('markResolved', $notification);
    }
}
