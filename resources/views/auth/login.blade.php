<x-guest-layout>
    <section class="auth">
        <div>
            <h1>{{ __('Login to application') }} {{ config('app.mode') }}</h1>

            <div>
                @include('auth.partials.login-form')
            </div>
        </div>
    </section>
</x-guest-layout>
