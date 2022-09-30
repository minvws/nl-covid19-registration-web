<x-guest-layout>
    <section class="auth">
        <div>
            <div class="error" role="group" aria-label="{{__('error') }}">
                <span>{{__('Error') }}:</span>
                <h1>
                    {{ __('Error') }}
                    {{ __(419) }}
                </h1>
                <p>{{ (App::isLocal() && !empty($exception->getMessage())) ? $exception->getMessage() : __('Page Expired') }}</p>
                <a href="{{ '/'.config('routes.login') }}">{{ __('Get back to work') }}</a>
            </div>
        </div>
    </section>
</x-guest-layout>
