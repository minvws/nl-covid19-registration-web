<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\NotificationService;
use SodiumException;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\Contracts\View\Factory;
use App\Http\Requests\MarkNotificationsResolved;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Auth\Access\AuthorizationException;

/**
 * Class NotificationController.
 *
 * @package App\Http\Controllers
 * @author annejan@noprotocol.nl
 */
class NotificationController extends BaseController
{
    protected NotificationService $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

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
            return redirect()->route('home');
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
        $notifications = $this->notificationService->fetch($pubKey, $user);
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

        $this->notificationService->markResolvedFromRequest($user, $request);

        return redirect()->route('notifications.index');
    }
}
