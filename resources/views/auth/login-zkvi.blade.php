<x-guest-layout>
    <section class="layout-authentication">
        <div>
            <h1>{{ __('Login to application') }} {{ config('app.mode') }}</h1>
            @include('auth.partials.login-form')
        </div>
    </section>
</x-guest-layout>
