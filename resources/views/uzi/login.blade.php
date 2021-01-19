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
                            <h2>{{ __('Inloggen met UZI-pas') }}</h2>
                            <div class="login-instructions" style="min-height: 183px;">
                                <ol style="list-style: decimal">
                                    <li>{{ __('Plaats uw UZI-pas in de kaartlezer en wacht tot het groene lampje brandt.') }}</li>
                                    <li>{{ __('Klik op de \'Inloggen met UZI-pas\' knop.') }}</li>
                                    <li>{{ __('Selecteer uw certificaat en druk op OK.') }}</li>
                                    <li>{{ __('Voer de pincode van het geselecteerde certificaat in en druk op OK.') }}</li>
                                </ol>
                                <p class="mt-4">
                                    Krijgt u de melding “Certificaat niet gevonden” of “Cannot establish a secure connection to server”?
                                </p>
                                <p class="mt-4">
                                    Controleer dan of u de juiste software gebruikt voor uw UZI pas.
                                </p>
                                <p>
                                    Download de <a href="https://www.uziregister.nl/uzi-pas/installatie-van-kaartlezer-en-software" target="_blank">officiële software</a> voor uw UZI pas.
                                </p>
                            </div>
                            <p class="pb-3 mt-4">
                                <a href="{{ route('uzi.auth') }}" class="ro-button ml-4">
                                    <img class="uzipas" src="{{ asset('img/uzipas.png') }}" alt="uzipas">
                                    <span class="ml-2">{{ __('Inloggen met UZI-pas') }}</span>
                                </a>
                            </p>
                        </div>
                    </div>
            </div>
        </div>
    </div>
</x-guest-layout>
