<x-guest-layout>
    <section class="auth">
        <div>
            <div class="error">
                <h1>
                    {{ __('Error') }}
                    {{ __(419) }}
                </h1>
                <p>{{ $exception->getMessage() ?: __('Page Expired') }}</p>
                <a href="{{ '/'.config('routes.login') }}">{{ __('Get back to work') }}</a>
            </div>
        </div>
    </section>
</x-guest-layout>
