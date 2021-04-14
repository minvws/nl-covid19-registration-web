<x-guest-layout>
    <div class="flex-grow flex flex-col items-center justify-center px-4 pb-3 sm:pb-6">
        <div class="w-full sm:max-w-xl">
            <h1 class="mb-4">
                {{ __('Login to application') }} {{ config('app.mode') }}
            </h1>

            <x-validation-errors class="mb-4" />

            <div class="ro-content-panel">
                @if (session('status'))
                    <div class="mb-4 font-medium text-sm text-green-600">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" autocomplete="off">
                    @csrf

                    <div class="ro-form-field">
                        <label for="email" class="ro-label">{{ __('Email') }}</label>
                        <input id="email" class="ro-input" type="email" name="email" :value="old('email')" required autocomplete="email" autofocus>
                    </div>

                    <div class="ro-form-field mt-4">
                        <label for="password" class="ro-label">{{ __('Password') }}</label>
                        <input id="password" class="ro-input" type="password" name="password" required autocomplete="current-password">
                    </div>

                    <div class="flex items-center justify-end mt-4">
                        @if (Route::has('password.request'))
                            <a class="underline text-sm text-gray-600 hover:text-gray-900" href="{{ route('password.request') }}">
                                {{ __('Forgot your password?') }}
                            </a>
                        @endif

                        <a href="{{ route('uzi.login') }}">{{ __('Login with UZI card') }}</a>

                        <x-button cypress-tag="login_btn" class="ml-4">{{ __('Login') }}</x-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>
