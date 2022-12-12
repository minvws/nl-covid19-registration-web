<?php

declare(strict_types=1);

namespace App\Services;

use App\Actions\ValidateUserRead;
use App\Models\User;
use App\Models\UserNotification;

/**
 * Class NotificationService
 *
 */
class NotificationService
{
    /**
     * Fetch notifications for a specific user
     *
     * @param string $pubKey
     * @param User $user
     * @return array
     */
    public function fetch(string $pubKey, User $user)
    {
        $notifications = [];
        foreach (
            $user->userNotifications()
                ->whereNull('resolved_at')
                ->orderBy('registered_at', 'DESC')
                ->get() as $notification
        ) {
            $notifications[] = [
                'id'                  => $notification->id,
                'message'             => $notification->getLocalizedEncryptedMessage($pubKey),
                'registered_at'       => $notification->getLocalizedRegisteredAt(),
                'source'              => $notification->source,
                'source_row'          => $notification->source_row,
                'source_filename'     => $notification->source_filename,
                'source_submitted_at' => $notification->source_submitted_at,
                'user_id'             => $notification->user_id,
                'user_name'           => $notification->user->name
            ];
        }
        return $notifications;
    }

    /**
     * Mark notifications as resolved.
     *
     * @param User $user
     * @param Mixed $request
     * @return array
     */
    public function markResolvedFromRequest(User $user, $request)
    {
        // Decode notification ids
        $resolvedNotificationIds = json_decode($request->resolvedIds);

        // Mark notifications as resolved
        $resolvedNotifications = [];
        foreach ($resolvedNotificationIds as $id) {
            /** @var UserNotification $notification */
            $notification = UserNotification::find($id);
            (new ValidateUserRead())->validate($user, $notification);

            $notification->resolved_at = now();
            $notification->save();
            $resolvedNotifications[] = $notification;
        }

        return $resolvedNotifications;
    }
}
