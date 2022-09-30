<x-guest-layout>
    <section class="auth">
        <div>
            <div class="error" role="group" aria-label="{{__('error') }}">
                <span>{{__('Error') }}:</span>
                <h1>
                    {{ __('Error') }}
                    {{ __(429) }}
                </h1>
                <p>{{ (App::isLocal() && !empty($exception->getMessage())) ? $exception->getMessage() : __('Too Many Requests') }}</p>
                <a href="{{ '/'.config('routes.login') }}">{{ __('Please wait a while') }}</a>
            </div>
        </div>
    </section>
</x-guest-layout>
