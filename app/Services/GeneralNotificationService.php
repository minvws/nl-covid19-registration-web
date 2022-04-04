<?php

declare(strict_types=1);

namespace App\Services;

use App\Http\Requests\MarkNotificationsResolved;
use App\Models\GeneralNotification;
use App\Models\User;

/**
 * Class GeneralNotificationService
 *
 */
class GeneralNotificationService
{
    /**
     * Mark notifications as resolved.
     *
     * @param User $user
     * @param MarkNotificationsResolved $request
     * @return array
     */
    public function markReadFromRequest(User $user, MarkNotificationsResolved $request): array
    {
        // Decode notification ids
        $resolvedNotificationIds = json_decode($request->resolvedIds);

        // Mark notifications as resolved
        $resolvedNotifications = [];
        foreach ($resolvedNotificationIds as $id) {
            /** @var ?GeneralNotification $notification */
            $notification = GeneralNotification::find($id);
            if (!$notification) {
                continue;
            }

            $notification->users()->attach($user->id);
            $resolvedNotifications[] = $notification;
        }

        return $resolvedNotifications;
    }
}
