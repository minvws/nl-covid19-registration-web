<x-guest-layout>
    <div class="flex-grow flex flex-col items-center justify-center px-4 pb-3 sm:pb-6">
        <div class="w-full sm:max-w-xl">
            <h1 class="mb-4">
                {{ __('Login to application') }} {{ config('app.mode') }}
            </h1>

            <p class="mb-4">
                {{ __('Please confirm access to your account by entering the authentication code provided by your authenticator application.') }}
            </p>

            <x-validation-errors class="mb-4" />

            <div class="ro-content-panel">
                <form method="POST" action="/two-factor-challenge"  autocomplete="off">
                    @csrf

                    <div class="ro-form-field mt-4">
                            <label for="code" class="ro-label">{{ __('Code') }}</label>
                            <input id="code" name="code" class="ro-input" type="text" inputmode="numeric" pattern="[0-9]*" required autofocus autocomplete="off" x-ref="code" />
                    </div>

                    <div class="flex items-center justify-end mt-4">
                        <x-button cypress-tag="login_btn" class="ml-4">
                            {{ __('Login') }}
                        </x-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>
