<x-guest-layout>
    <section>
        <div>
            <h1>{{ __('Login to application') }} {{ config('app.mode') }}</h1>

            <div class="column-2">
                @include('auth.partials.login-form')
                @if(!config('registration.enabled'))
                    @include('auth.partials.signup-closed-message')
                @endif
            </div>
        </div>
    </section>
</x-guest-layout>
