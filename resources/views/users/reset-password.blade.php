<x-guest-layout>
    <section class="auth">
        <div>
            <h1>{{ __('Password credentials') }}</h1>

            <form
                class="horizontal-view"
                method="POST"
                action="{{ route('password.request.token.post', ['token' => $token]) }}"
                autocomplete="off">
                <x-validation-errors />

                <input type="hidden" name="token" value="{{ $token }}">
                <input type="hidden" name="email" value="{{ $email }}">

                @if (session('status'))
                    <div>{{ session('status') }}</div>
                @endif

                <div>
                    <label for="password">{{ __('Password') }}</label>
                    <input id="password" type="password" name="password" required autofocus>
                </div>

                <div>
                    <label for="password_confirmation">{{ __('Password confirmation') }}</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required>
                </div>

                <x-button>{{ __('Submit') }}</x-button>
            </form>
        </div>
        </div>
</x-guest-layout>
