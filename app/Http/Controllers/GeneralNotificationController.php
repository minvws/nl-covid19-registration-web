<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\GeneralNotificationPatchRequest;
use App\Http\Requests\GeneralNotificationRequest;
use App\Http\Requests\MarkNotificationsResolved;
use App\Models\GeneralNotification;
use App\Models\User;
use App\Services\GeneralNotificationService;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

class GeneralNotificationController
{
    protected GeneralNotificationService $generalNotificationService;

    public function __construct(GeneralNotificationService $generalNotificationService)
    {
        $this->generalNotificationService = $generalNotificationService;
    }

    /**
     * @return View|Factory
     */
    public function create(): Factory|View
    {
        return view('general-notifications.create')
            ->with([
                'notification' => null,
                'enabledNotifications' => GeneralNotification::enabled()->get(),
                'disabledNotifications' => GeneralNotification::disabled()->get(),
            ]);
    }

    public function store(GeneralNotificationRequest $request): RedirectResponse
    {
        GeneralNotification::create($request->validated());

        return redirect()
            ->route('general-notifications.create')
            ->with('success', __('Notification created.'));
    }

    public function edit(GeneralNotification $notification): Factory|View
    {
        return view('general-notifications.create')
            ->with([
                'notification' => $notification,
                'enabledNotifications' => GeneralNotification::enabled()->get(),
                'disabledNotifications' => GeneralNotification::disabled()->get(),
            ]);
    }

    public function update(GeneralNotificationRequest $request, GeneralNotification $notification): RedirectResponse
    {
        $notification->update($request->validated());

        return redirect()
            ->route('general-notifications.create')
            ->with('success', __('Notification updated.'));
    }

    public function patch(GeneralNotificationPatchRequest $request, GeneralNotification $notification): RedirectResponse
    {
        $notification->update($request->validated());

        return redirect()
            ->route('general-notifications.create')
            ->with('success', __('Notification updated'));
    }

    public function destroy(GeneralNotification $notification): RedirectResponse
    {
        $notification->users()->detach();
        $notification->delete();

        return redirect()
            ->route('general-notifications.create')
            ->with('success', __('Notification deleted.'));
    }

    public function markRead(MarkNotificationsResolved $request): Response
    {
        /** @var User $user */
        $user = Auth::user();

        $this->generalNotificationService->markReadFromRequest($user, $request);

        return response()->noContent();
    }
}
