<x-guest-layout>
    <section class="auth">
        <div>
            <h1>{{ __('Login to application') }} {{ config('app.mode') }}</h1>

            <form
                class="horizontal-view"
                method="POST"
                action="{{ route('login') }}"
                autocomplete="off"
            >
                <x-validation-errors />

                @if (session('status'))
                    <div>{{ session('status') }}</div>
                @endif

                <fieldset>
                    <legend>{{__('Login details') }}</legend>
                    <div>
                        <label for="email">{{ __('Email') }}</label>
                        <input id="email" type="email" name="email" :value="old('email')" required @if(config('app.mode') == 'ZKVI') autocomplete="off" @else autocomplete="email" @endif autofocus>
                    </div>

                    <div>
                        <label for="password">{{ __('Password') }}</label>
                        <input id="password" type="password" name="password" required @if(config('app.mode') == 'ZKVI') autocomplete="off" @else autocomplete="current-password" @endif>
                    </div>

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}">
                            {{ __('Forgot your password?') }}
                        </a>
                    @endif

                    @if(config('app.mode') !== 'ZKVI')
                        <a href="{{ route('uzi.login') }}">{{ __('Login with UZI card') }}</a>
                    @endif

                    @if(config('uzi.pilot.oidc_client.enabled'))
                        <a href="{{ route('uzi-pilot.login') }}">{{ __('Login with UZI pilot') }}</a>
                    @endif
                </fieldset>

                <x-button id="submitLogin">{{ __('Login') }}</x-button>
            </form>
        </div>
    </div>
</x-guest-layout>
