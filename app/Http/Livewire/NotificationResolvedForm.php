<?php

namespace App\Http\Livewire;

use App\Actions\ValidateUserRead;
use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Laravel\Jetstream\RedirectsActions;
use Livewire\Component;

/**
 * Class NotificationResolvedForm
 * @package App\Http\Livewire
 */
class NotificationResolvedForm extends Component
{
    use RedirectsActions;

    /**
     * The notification instance.
     *
     * @var UserNotification
     */
    public $notification;

    /**
     * Indicates that a user is confirming.
     *
     * @var bool
     */
    public $confirmingMarkResolved = false;

    /**
     * Mount the component.
     *
     * @param  UserNotification  $notification
     * @return void
     */
    public function mount(UserNotification $notification)
    {
        $this->notification = $notification;
    }

    /**
     * Mark the notification as read.
     *
     * @param ValidateUserRead $validator
     * @return void
     * @throws AuthorizationException
     * @throws \Exception
     */
    public function markNotificationRead(ValidateUserRead $validator)
    {
        /** @var User $user */
        $user = Auth::user();
        $validator->validate($user, $this->notification);
        $this->notification->resolved_at = now();
        $this->notification->save();
        $this->redirectRoute(config('routes.notifications').'.index');
    }

    /**
     * @return Factory|View
     */
    public function render()
    {
        /** @var User $user */
        $user = Auth::user();
        return view('notifications.notification-resolved-form', [
            'notifications' => $user->userNotifications->whereNull('resolved_at'),
        ]);
    }
}
