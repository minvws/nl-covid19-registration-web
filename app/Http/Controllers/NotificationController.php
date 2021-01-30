<?php

namespace App\Http\Controllers;

use App\Actions\ValidateUserRead;
use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

/**
 * Class UserController.
 *
 * @package App\Http\Controllers
 * @author annejan@noprotocol.nl
 */
class NotificationController extends Controller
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
        if ($user->hasUnresolvedNotifications()) {
            return view('notifications.index', [
                'notifications' => $user->userNotifications->whereNull('resolved_at'),
            ]);
        }

        return redirect()->route(config('routes.vaccinations') . '.create');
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
     * Mark the notification as read.
     *
     * @param UserNotification $notification
     * @return RedirectResponse
     */
    public function markRead(UserNotification $notification): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        (new ValidateUserRead())->validate($user, $notification);

        $notification->resolved_at = now();
        $notification->save();

        return redirect()->route(config('routes.notifications') . '.index');
    }
}
