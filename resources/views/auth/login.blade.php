<x-guest-layout>
    <section class="auth">
        <div>
            <h1>{{ __('Login to application') }} {{ config('app.mode') }}</h1>

            <form method="POST" action="{{ route('login') }}" autocomplete="off">
                <x-validation-errors />

                @if (session('status'))
                    <div>{{ session('status') }}</div>
                @endif

                @csrf

                <div>
                    <label for="email">{{ __('Email') }}</label>
                    <input id="email" type="email" name="email" :value="old('email')" required autocomplete="email" autofocus>
                </div>

                <div>
                    <label for="password">{{ __('Password') }}</label>
                    <input id="password" type="password" name="password" required autocomplete="current-password">
                </div>

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}">
                        {{ __('Forgot your password?') }}
                    </a>
                @endif

                <a href="{{ route('uzi.login') }}">{{ __('Login with UZI card') }}</a>

                <x-button cypress-tag="login_btn">{{ __('Login') }}</x-button>
            </form>
        </div>
    </div>
</x-guest-layout>
