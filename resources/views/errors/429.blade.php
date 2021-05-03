<x-guest-layout>
    <section class="auth">
        <div>
            <div class="error">
                <h1>
                    {{ __('Error') }}
                    {{ __(429) }}
                </h1>
                <p>{{ $exception->getMessage() ?: __('Too Many Requests') }}</p>
                <a href="{{ '/'.config('routes.login') }}">{{ __('Please wait a while') }}</a>
            </div>
        </div>
    </section>
</x-guest-layout>
