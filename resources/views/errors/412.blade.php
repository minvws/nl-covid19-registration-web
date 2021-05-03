<x-guest-layout>
    <section class="auth">
        <div>
            <div class="error">
                <h1>
                    {{ __('Error') }}
                    {{ __(412) }}
                </h1>
                <p>{{ $exception->getMessage() ?: __('Precondition Failed') }}</p>
                <a href="{{ '/'.config('routes.login') }}">{{ __('Get back to work') }}</a>
            </div>
        </div>
    </section>
</x-guest-layout>
