<x-guest-layout>
    <section class="auth">
        <div>
            <div class="error">
                <h1>
                    {{ __('Error') }}
                    {{ __(404) }}
                </h1>
                <p>{{ $exception->getMessage() ?: __('Not Found') }}</p>
                <a {{ cypress("back_link") }} href="{{ '/'.config('routes.login') }}">{{ __('Get back to work') }}</a>
            </div>
        </div>
    </section>
</x-guest-layout>
