<x-guest-layout>
    @if (session('status'))
        <section class="confirmation">
            <span>{{ __('Confirmation') }}:</span>
            <div>{{ session('status') }}</div>
        </section>
    @endif

    <section class="layout-authentication">
        <div>
            <h1>{{ __('Login with UZI card') }}</h1>
            <p>{{ __('Follow the instructions to login with your UZI card') }}</p>
            <ol>
                <li>{{ __('Place your UZI card in the card reader and wait until the green light is lit.') }}</li>
                <li>{{ __('Click on the \'Login with UZI card\' button.') }}</li>
                <li>{{ __('Select your certificate and press OK.') }}</li>
                <li>{{ __('Enter the PIN code for the selected certificate and press OK.') }}</li>
            </ol>

            <div class="explanation" role="group" aria-label="{{__('explanation') }}">
                <span>{{__('Explanation') }}:</span>
                <p>
                    {!! __('If you see the message “Certificaat niet gevonden” or “Cannot establish a secure connection to server”, check you are using the correct <a href="https://www.uziregister.nl/uzi-pas/activeer-en-installeer-uw-uzi-pas" rel="external" target="_blank">card reader and software</a> for your UZI card') !!}
                </p>
            </div>
            <p>
                <a href="{{ route('uzi.auth') }}" class="button">
                    <img src="{{ asset('img/uzipas.png') }}" alt="uzipas">
                    {{ __('Login with UZI card') }}
                </a>
            </p>
        </div>
    </section>
</x-guest-layout>
