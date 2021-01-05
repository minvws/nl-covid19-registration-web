<x-app-layout>
    <div class="flex-grow flex flex-col items-center px-4 pb-4 sm:pb-8">
        <div class="w-full sm:max-w-2xl">
            <h1 class="mb-4">
                {{ __('Register vaccination') }}
            </h1>

            <form id="register-vaccination" method="POST" action="{{ route(config('routes.vaccinations').'.store') }}"
                onsubmit="submitRegisterVaccination(event)" autocomplete="off">
                @csrf
                <input type="hidden" name="pubkey" id="pubkey" value="{{ config('crypto.pubkey_client') }}">
                <input type="hidden" name="js_detected" id="js_detected" value="0">
                <input type="hidden" name="source" id="source" value="web">
                @error('pubkey') <span class="text-red-500" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)">{{ $message }}</span>@enderror

                <div class="ro-content-panel">
                    <fieldset class="ro-form-field" aria-labelledby="registration-legend">
                        <span class="ro-label" id="registration-legend">
                            {{ __('Registration') }}
                        </span>
                        <ul class="block">
                            <li>
                                <input type="radio" name="type" checked id="type-bsn" value="bsn" class="ro-radio" onchange="window.switchRegistration('bsn')">
                                <label for="type-bsn" class="pl-2"> {{ __('BSN') }}</label>
                            </li>
                            <li>
                                <input type="radio" name="type" id="type-zorgnummer" value="zorgnummer" class="ro-radio" onchange="window.switchRegistration('zorgnummer')">
                                <label for="type-zorgnummer" class="pl-2">{{ __('Zorgnummer') }}</label>
                            </li>
                            <li>
                                <input type="radio" name="type" id="type-no-opt-in" value="no-opt-in" class="ro-radio" onchange="window.switchRegistration('no-opt-in')">
                                <label for="type-no-opt-in" class="pl-2">{{ __('No opt-in') }}</label>
                            </li>
                        </ul>
                    </fieldset>

                    <div class="ro-form-field mt-4 block_registration block_bsn">
                        <x-label for="bsn">
                            {{ __('BSN') }}
                        </x-label>
                        <x-input onchange="window.resetNotificationPolling()"
                            id="bsn" name="bsn"
                            type="text" pattern="[0-9]*" inputtype="numeric"
                            autofocus autocomplete="off"/>
                        @error('bsn') <span class="text-red-500" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)">{{ $message }}</span>@enderror
                        <span class="text-red-500 block mt-2 inline hidden"></span>
                    </div>

                    <div class="ro-form-field mt-4 hidden block_registration block_zorgnummer">
                        <x-label for="zorgnummer">
                            {{ __('Zorgnummer') }}
                        </x-label>
                        <x-input onchange="window.resetNotificationPolling()"
                            id="zorgnummer" name="zorgnummer"
                            type="text" autocomplete="off"/>
                        @error('zorgnummer') <span class="text-red-500" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)">{{ $message }}</span>@enderror
                        <span class="text-red-500 block mt-2 inline hidden"></span>
                    </div>

                    <div class="ro-form-field mt-4">
                        <x-label for="date_of_birth">
                            {{ __('Year of birth') }}
                        </x-label>
                        <x-input onchange="window.resetNotificationPolling()"
                            id="date_of_birth" name="date_of_birth"
                            type="text" inputmode="numeric" pattern="(19|20)[0-9]{2}"
                            minlength="4" maxlength="4" autocomplete="off"/>
                        @error('date_of_birth') <span class="text-red-500" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)">{{ $message }}</span>@enderror
                        <span class="text-red-500 block mt-2 inline hidden"></span>
                    </div>

                    <div class="ro-form-field mt-4">
                        <x-label for="surname">
                            {{ __('Surname') }}
                        </x-label>
                        <x-input onchange="window.resetNotificationPolling()"
                            id="surname" name="surname"
                            type="text" autocomplete="off"/>
                        @error('surname') <span class="text-red-500" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)">{{ $message }}</span>@enderror
                        <span class="text-red-500 block mt-2 inline hidden"></span>
                    </div>

                    <div class="ro-form-field mt-4">
                        <x-label for="date_of_vaccination" >
                            {{ __('Date of injection') }}
                        </x-label>
                        <x-input onchange="window.resetNotificationPolling()"
                            id="date_of_vaccination" name="date_of_vaccination"
                            type="date" autocomplete="off"/>
                        @error('date_of_vaccination') <span class="text-red-500" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)">{{ $message }}</span>@enderror
                        <span class="text-red-500 block mt-2 inline hidden"></span>
                    </div>

                    <div class="ro-form-field mt-4">
                        <x-label for="lot_number">
                            {{  __('Vaccine name') }}
                        </x-label>
                        <div class="ro-select">
                            <select onchange="window.resetNotificationPolling()"
                                id="vaccine_name" name="vaccine_name" autocomplete="off">
                                <option value=""></option>
                                @foreach (config('vaccins') as $vaccin)
                                    <option value="{{ $vaccin }}">{{ $vaccin }}</option>
                                    {{ $vaccin }}
                                @endforeach
                            </select>
                        </div>
                        @error('vaccine_name') <span class="text-red-500" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)">{{ $message }}</span>@enderror
                        <span class="text-red-500 block mt-2 inline hidden"></span>
                    </div>

                    <div class="ro-form-field mt-4">
                        <x-label for="lot_number">
                            {{  __('Lot_number') }}
                        </x-label>
                        <x-input onchange="window.resetNotificationPolling()"
                            id="lot_number" name="lot_number"
                            type="text" autocomplete="off"/>
                        @error('lot_number') <span class="text-red-500" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)">{{ $message }}</span>@enderror
                        <span class="text-red-500 block mt-2 inline hidden"></span>
                    </div>

                    <div class="ro-form-field mt-4">
                        <x-label for="vaccination_number">
                            {{ __('Vaccination') }}
                        </x-label>
                        <div class="ro-select">
                            <select onchange="window.resetNotificationPolling()"
                                id="vaccination_number" name="vaccination_number" autocomplete="off">
                                <option value="1" selected>{{ __('First') }}</option>
                                <option value="2">{{ __('Second') }}</option>
                            </select>
                        </div>
                        @error('vaccination_number') <span class="text-red-500" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)">{{ $message }}</span>@enderror
                        <span class="text-red-500 block mt-2 inline hidden"></span>
                    </div>

                    <div class="ro-form-field mt-4">
                        <x-label for="location">
                            {{  __('Location') }}
                        </x-label>

                        <x-input onchange="window.resetNotificationPolling()"
                            id="location" name="location"
                            type="text" autocomplete="off"/>
                        @error('location') <span class="text-red-500" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)">{{ $message }}</span>@enderror
                        <span class="text-red-500 block mt-2 inline hidden"></span>
                    </div>

                    <div class="ro-form-field mt-4">
                        <x-label for="agb_code">
                            {{ __('AGB') }}
                        </x-label>

                        <x-input onchange="window.resetNotificationPolling()"
                            id="agb_code" name="agb_code"
                            type="text" autocomplete="off"/>
                        @error('agb_code') <span class="text-red-500" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)">{{ $message }}</span>@enderror
                        <span class="text-red-500 block mt-2 inline hidden"></span>
                    </div>

                    <div class="ro-form-field mt-4">
                        <x-label for="applicator">
                            {{ __('Applicator') }}
                        </x-label>

                        <x-input onchange="window.resetNotificationPolling()"
                            id="applicator" name="applicator"
                            type="text" autocomplete="off"/>
                        @error('applicator') <span class="text-red-500" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)">{{ $message }}</span>@enderror
                        <span class="text-red-500 block mt-2 inline hidden"></span>
                    </div>

                    <div class="ro-form-field mt-4">
                        <x-label for="applicator_function">
                            {{ __('Applicator function') }}
                        </x-label>

                        <x-input onchange="window.resetNotificationPolling()"
                            id="applicator_function" name="applicator_function"
                            type="text" autocomplete="off"/>
                        @error('applicator_function') <span class="text-red-500" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)">{{ $message }}</span>@enderror
                        <span class="text-red-500 block mt-2 inline hidden"></span>
                    </div>

                    <div class="ro-form-field mt-4">
                        <x-label for="lot_number">
                            {{ __('Selection criterion') }}
                        </x-label>
                        <div class="ro-select">
                            <select onchange="window.resetNotificationPolling()"
                                id="selection_criterion" name="selection_criterion">
                                <option value=""></option>
                                <option value="1">{{ __('Medisch') }}</option>
                                <option value="2">{{ __('Beroeps') }}</option>
                                <option value="3">{{ __('Leeftijd') }}</option>
                            </select>
                        </div>
                        @error('selection_criterion') <span class="text-red-500" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)">{{ $message }}</span>@enderror
                        <span class="text-red-500 block mt-2 inline hidden"></span>
                    </div>

                    <div class="ro-form-field mt-4">
                        <x-label for="note">
                            {{ __('Note') }}
                        </x-label>
                        <textarea onchange="window.resetNotificationPolling()"
                            id="note" name="note" class="to-textarea" autocomplete="off"></textarea>
                        @error('note') <span class="text-red-500" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)">{{ $message }}</span>@enderror
                        <span class="text-red-500 block mt-2 inline hidden"></span>
                    </div>

                    <div class="flex items-center justify-end mt-4">
                        <x-button>
                            {{ __('Register') }}
                        </x-button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
