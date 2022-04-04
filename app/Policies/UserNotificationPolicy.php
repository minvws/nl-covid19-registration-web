<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\UserNotification;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

/**
 * Class UserNotificationPolicy
 *
 * @package App\Policies
 * @author annejan@noprotocol.nl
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
    public function markResolved(User $user, UserNotification $notification): bool
    {
        return $user->users()->pluck('id')->add($user->id)->contains($notification->user_id);
    }
}
