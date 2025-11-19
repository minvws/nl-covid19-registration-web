@if(config('app.env') == "staging")
    @if(!Session::get('logo'))
        <a
            href="?logo=1"
            class="ro-logo"
            aria-label="{{__('Logo BRBA staging environment, switch to production logo') }}">
            <img src="{{ asset('img/staging-logo.svg') }}" alt="{{ __('Logo BRBA staging environment') }}" />
            {{ __('Staging environment') }}
        </a>
    @else
        <a
            href="?logo=0"
            class="ro-logo"
            aria-label="{{__('Logo Government of the Netherlands, switch to staging logo') }}">
            <img src="{{ asset('theme/ro-logo.svg') }}" alt="{{__('Logo Government of the Netherlands')}}" />
            {{__('Government of the Netherlands')}}
        </a>
    @endif
@else
    <a
        href="/"
        class="ro-logo"
        aria-label="{{__('Logo Government of the Netherlands, go to BRBA homepage') }}">
        <img src="{{ asset('theme/ro-logo.svg') }}" alt="{{__('Logo Government of the Netherlands')}}" />
        {{__('Government of the Netherlands')}}
    </a>
@endif
