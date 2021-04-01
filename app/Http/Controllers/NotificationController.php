<?php

namespace App\Http\Controllers;

use App\Actions\ValidateUserRead;
use App\Http\Requests\MarkNotificationsResolved;
use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use SodiumException;

/**
 * Class UserController.
 *
 * @package App\Http\Controllers
 * @author annejan@noprotocol.nl
 */
class NotificationController extends BrbaController
{
    /**
     * Show a users notifications, or lack there of.
     *
     * @return Application|Factory|View|RedirectResponse
     */
    public function index()
    {
        /** @var User $user */
        $user = Auth::user();
        if (!$user->hasUnresolvedNotifications()) {
            return redirect()->route(config('routes.vaccinations') . '.create');
        }

        return view('notifications.index');
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws SodiumException
     */
    public function fetch(Request $request): JsonResponse
    {
        /** @var string $pubKey */
        $pubKey = $request->header('X-PUBKEY');
        /** @var User $user */
        $user = Auth::user();
        $notifications = [];
        foreach ($user->userNotifications->whereNull('resolved_at')->sortBy("source_row") as $notification) {
            $notifications[] = [
                'id' => $notification->id,
                'message' => $notification->getLocalizedEncryptedMessage($pubKey),
                'registered_at' => $notification->getLocalizedRegisteredAt(),
                'source' => $notification->source,
                'source_row' => $notification->source_row,
                'source_filename' => $notification->source_filename,
                'source_submitted_at' => $notification->source_submitted_at,
            ];
        }
        return response()->json(["notifications" => $notifications]);
    }

    /**
     * @return JsonResponse
     */
    public function poll(): JsonResponse
    {
        /** @var User $user */
        $user = Auth::user();

        return response()->json($user->hasUnresolvedNotifications());
    }

    /**
     * Mark notifications as resolved.
     *
     * @param MarkNotificationsResolved $request
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public function markResolved(MarkNotificationsResolved $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        // Decode notification ids
        $resolvedNotificationIds = json_decode($request->resolvedIds);
        if (!$resolvedNotificationIds) {
            return redirect()->route(config('routes.notifications') . '.index');
        }

        // Mark notifications as resolved
        foreach ($resolvedNotificationIds as $id) {
            /** @var UserNotification $notification */
            $notification = UserNotification::find($id);
            (new ValidateUserRead())->validate($user, $notification);

            $notification->resolved_at = now();
            $notification->save();
        }

        return redirect()->route(config('routes.notifications') . '.index');
    }
}
