@unless(request()->routeIs(config('routes.notifications').'.index'))
<div
    id="notificationWarning"
    role="alert"
    aria-live="polite"
    class="{{ Auth::user()->hasUnresolvedNotifications() ? '' : 'hidden' }} ro-feedback-panel flex justify-center px-4 bg-ro-donkergeel-tint2"
>
    <div class="flex flex-grow w-full max-w-4xl space-x-4">
        <span class="flex-2 icon"></span>
        <p class="flex-grow">
            {{ __('There is an unread notification for you') }}
        </p>
        <a href="{{route(config('routes.notifications').'.index') }}">
            {{ __('Read notifications') }}
        </a>
    </div>
</div>
@endunless
