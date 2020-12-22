<?php

namespace App\Policies;

use App\Models\UserNotification;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

/**
 * Class UserNotificationPolicy
 *
 * @package App\Policies
 * @author brouwer@annejan.com
 */
class UserNotificationPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can mark this notification as read.
     *
     * @param User $user
     * @param UserNotification $notification
     * @return bool
     */
    public function markRead(User $user, UserNotification $notification): bool
    {
        return $notification->user_id === $user->id;
    }
}
