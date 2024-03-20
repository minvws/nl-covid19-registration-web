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
        <legend>{{ __('Login with email address') }}</legend>
        <div>
            <label for="email">{{ __('Email') }}</label>
            <input id="email" type="email" name="email" :value="old('email')" required @if(config('app.mode') === 'ZKVI') autocomplete="off" @else autocomplete="email" @endif autofocus>
        </div>

        <div>
            <label for="password">{{ __('Password') }}</label>
            <input id="password" type="password" name="password" required @if(config('app.mode') === 'ZKVI') autocomplete="off" @else autocomplete="current-password" @endif>
        </div>

        @if (Route::has('password.request'))
            <a href="{{ route('password.request') }}">
                {{ __('Forgot your password?') }}
            </a>
        @endif

        @if(config('registration.enabled'))
            <a href="https://aanmelden.brba.nl">
                {{ __("Don't have an account for BRBA?") }}
            </a>
        @endif

        <x-button id="submitLogin">{{ __('Login') }}</x-button>

        @if(config('app.mode') === 'BRBA')
            <a href="{{ route('uzi.login') }}">{{ __('Login with UZI card') }}</a>
        @endif
    </fieldset>
</form>
