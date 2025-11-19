<x-guest-layout>
    <section class="layout-authentication">
        <div>
            <h1>{{ __('Login to application') }} {{ config('app.mode') }}</h1>

            <p>
                {{ __('Please confirm access to your account by entering the authentication code provided by your authenticator application.') }}
            </p>


            <form
                class="horizontal-view"
                method="POST"
                action="/two-factor-challenge"
                autocomplete="off"
            >
                @csrf
                <x-validation-errors />

                <fieldset>
                    <legend>{{__('Authentication') }}</legend>
                    <div>
                        <label for="code">{{ __('Code') }}</label>
                        <input id="code" name="code" type="text" inputmode="numeric" pattern="[0-9]*" required autofocus autocomplete="off" x-ref="code" />
                    </div>
                </fieldset>

                <x-button id="submitTwoFactor">{{ __('Login') }}</x-button>
            </form>
        </div>
    </section>
</x-guest-layout>
