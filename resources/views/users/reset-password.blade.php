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
                @csrf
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

                <fieldset>
                    <legend>{{__('Configure 2FA') }}</legend>

                    <div class="qr-code" data-2fa-token="" role="img" aria-label="{{ __('QR code') }}">
                        <a href="{{ $user->twoFactorQrCodeUrl() }}">{!! $user->twoFactorQrCodeSvg() !!}</a>
                        <p>{{ __('Please scan this QR code using your 2FA application and confirm with the generated code.') }}</p>
                    </div>

                    <div>
                        <label for="code">{{ __('Code') }}</label>
                        <input id="code" name="code" type="text" inputmode="numeric" pattern="[0-9]*" required autofocus autocomplete="off" x-ref="code" />
                    </div>
                </fieldset>

                <x-button>{{ __('Submit') }}</x-button>
            </form>
        </div>
        </div>
</x-guest-layout>
