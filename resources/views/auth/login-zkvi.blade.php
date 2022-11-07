<x-guest-layout>
    <section class="auth">
        <div>
            <h1>{{ __('Login to application') }} {{ config('app.mode') }}</h1>
            @include('auth.partials.login-form')
        </div>
    </section>
</x-guest-layout>
