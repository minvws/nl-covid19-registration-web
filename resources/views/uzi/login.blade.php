<x-guest-layout>
    <div class="flex-grow flex flex-col items-center justify-center px-4 pb-3 sm:pb-6">
        <div class="w-full sm:max-w-xl">

            <div class="ro-content-panel">
                @if (session('status'))
                    <div class="mb-4 font-medium text-sm text-green-600">
                        {{ session('status') }}
                    </div>
                @endif

                    <div class="col-12 col-md-6" id="uzi">
                        <div class="readonly-block login-method">
                            <h2>{{ __('Login with UZI card') }}</h2>
                            <div class="login-instructions" style="min-height: 183px;">
                                <ol style="list-style: decimal">
                                    <li>{{ __('Place your UZI card in the card reader and wait until the green light is lit.') }}</li>
                                    <li>{{ __('Click on the \'Login with UZI card\' button.') }}</li>
                                    <li>{{ __('Select your certificate and press OK.') }}</li>
                                    <li>{{ __('Enter the PIN code for the selected certificate and press OK.') }}</li>
                                </ol>
                                <p class="mt-4">
                                    {{ __("Are you seeing the message “Certificaat niet gevonden” or “Cannot establish a secure connection to server”?") }}
                                </p>
                                <p class="mt-4">
                                    {{ __("Check if you use the correct software for your UZI card") }}
                                </p>
                                <p>
                                    {!! __('Download the <a href="https://www.uziregister.nl/uzi-pas/installatie-van-kaartlezer-en-software" target="_blank">official software</a> for your UZI card.') !!}
                                </p>
                            </div>
                            <p class="pb-3 mt-4">
                                <a href="{{ route('uzi.auth') }}" class="ro-button ml-4">
                                    <img class="uzipas" src="{{ asset('img/uzipas.png') }}" alt="uzipas">
                                    <span class="ml-2">{{ __('Login with UZI card') }}</span>
                                </a>
                            </p>
                        </div>
                    </div>
            </div>
        </div>
    </div>
</x-guest-layout>
