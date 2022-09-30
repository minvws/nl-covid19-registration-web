@if(Auth::user())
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
        <p>
            <span>{{__('Warning') }}:</span> {{ __('There is an unread notification for you') }} <br />
            <a href="{{route(config('routes.notifications').'.index') }}">{{ __('Read notifications') }}</a>
        </p>
    </div>
</section>
@endunless
@endif
