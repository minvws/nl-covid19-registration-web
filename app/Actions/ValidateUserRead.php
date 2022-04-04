<?php

declare(strict_types=1);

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
     * Validate that the user is allowed to mark the notification as read.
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
