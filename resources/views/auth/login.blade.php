<x-guest-layout>
    <section>
        <div>
            <h1>{{ __('Login to application') }} {{ config('app.mode') }}</h1>

            <div class="column-2">
                @include('auth.partials.login-form')
                @include('auth.partials.uzi-pilot-message')
            </div>
        </div>
    </section>
</x-guest-layout>
