@unless(request()->routeIs(config('routes.notifications').'.index'))
<section
    id="notificationWarning"
    role="alert"
    aria-live="polite"
    class="{{ Auth::user()->hasUnresolvedNotifications() ? '' : 'hidden' }} warning no-print"
    role="group"
    aria-label="{{__('warning') }}"
>
    <div>
        <span>{{__('Warning') }}:</span>
        <p>{{ __('There is an unread notification for you') }}</p>
        <a href="{{route(config('routes.notifications').'.index') }}">{{ __('Read notifications') }}</a>
    </div>
</section>
@endunless
