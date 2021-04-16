<x-app-layout>
    <div class="flex-grow flex flex-col items-center px-4 pb-4 sm:pb-8">
        <div class="w-full sm:max-w-2xl">
            <div class="flex mb-4 justify-end">
                <h1 class="flex-auto">
                    {{ __('Register vaccination') }}
                </h1>
                @if(config('app.mode') != 'ZKVI')
                <div class="flex-1">
                    <a href="{{ route(config('routes.vaccinations').'.import') }}" class="ro-tekst-button">
                        {{ __('Import CSV') }}
                    </a>
                </div>
                @endif
            </div>
            @if(config('app.mode') == 'ZKVI')
            <form
                id="import-dossier-vaccination"
                class="dossier"
                name="import-dossier-vaccination"
                method="POST" action="{{ route(config('routes.vaccinations').'.dossier.store') }}"
                autocomplete="off"
            >
                @csrf
                <input type="hidden" name="pubkey" id="pubkey" value="{{ config('crypto.pubkey_client') }}">
                <input type="hidden" name="validate_agb_code_route" value="{{ route(config('routes.vaccinations').'.validate') }}">
                <input type="hidden" name="js_detected" id="js_detected" value="0">
                <input type="hidden" name="source" id="source" value="web">
                <input type="hidden" name="row_number" id="row_number" value="">
                <input type="hidden" name="filename" id="filename" value="">
                <input type="hidden" name="vaccinationBatches" id="vaccinationBatches" value="{{ $vaccinationBatches->toJson() }}">
                <input type="hidden" name="vaccineProductNames" id="vaccineProductNames" value="{{ $vaccineProductNames->toJson() }}">
                <input type="hidden" name="type" value="dossier_vaccination">
                @error('pubkey') <span class="text-ro-rood ">{{ $message }}</span>@enderror

                <p class="text-right text-sm text-ro-grijs-7" aria-hidden>* {{ __('required fields') }}</p>
                <div class="ro-content-panel mb-4">

                    <div class="ro-label" id="registration-legend">
                        <strong>{{ __('Qr scannen') }}</strong>
                    </div>

                    <div class="ro-form-field mt-4">
                        <x-label for="qr_code">
                            {{ __('QR scan') }}
                        </x-label>
                        <textarea
                                id="qr_code" name="qr_code" class="to-textarea" autocomplete="off"></textarea>
                        @error('qr_code')
                            <span class="flex flex-grow w-full ro-error-panel inline p-4 ">
                                <span class="flex-2 icon mr-4"></span>
                                <p class="flex-grow text">{{ $message }}</p>
                            </span>
                        @enderror
                        <span class="flex flex-grow w-full ro-error-panel inline p-4 hidden">
                            <span class="flex-2 icon mr-4"></span>
                            <p class="flex-grow text"></p>
                        </span>
                    </div>

                    <div class="ro-form-field mt-4">
                        <x-label>
                            {{  __('Naam') }}
                        </x-label>

                        <div id="confirm_name"></div>
                        <span class="flex flex-grow w-full ro-error-panel inline p-4 hidden" id="confirm_name_failed">
                            <span class="flex-2 icon mr-4"></span>
                            <p class="flex-grow text"></p>
                        </span>
                    </div>

                    <div class="ro-label mt-4">
                        <strong>{{ __('Or manual entry') }}</strong>
                    </div>

                    <div class="ro-form-field mt-4">
                        <x-label for="dossier_id">
                            {{ __('Dossier ID') }}
                        </x-label>
                        <input
                                id="dossier_id" name="dossier_id" class="to-textarea" autocomplete="off"></input>
                        @error('dossier_id')
                            <span class="flex flex-grow w-full ro-error-panel inline p-4 ">
                                <span class="flex-2 icon mr-4"></span>
                                <p class="flex-grow text">{{ $message }}</p>
                            </span>
                        @enderror
                        <span class="flex flex-grow w-full ro-error-panel inline p-4 hidden">
                            <span class="flex-2 icon mr-4"></span>
                            <p class="flex-grow text"></p>
                        </span>
                    </div>

                    <div class="ro-form-field mt-4">
                        <x-label for="vaccine_name">
                            {{  __('Vaccine name') }}
                        </x-label>
                        <div class="ro-select">
                            <select
                                id="vaccine_name" name="vaccine_name" autocomplete="off">
                                @foreach ($vaccineProductNames as $vaccin)
                                    <option value="{{ $vaccin }}">{{ $vaccin }}</option>
                                    {{ $vaccin }}
                                @endforeach
                            </select>
                        </div>
                        @error('vaccine_name')
                            <span class="flex flex-grow w-full ro-error-panel inline p-4 ">
                                <span class="flex-2 icon mr-4"></span>
                                <p class="flex-grow text">{{ $message }}</p>
                            </span>
                        @enderror
                        <span class="flex flex-grow w-full ro-error-panel inline p-4 hidden">
                            <span class="flex-2 icon mr-4"></span>
                            <p class="flex-grow text"></p>
                        </span>
                    </div>

                    <div class="ro-form-field mt-4">
                        <x-label for="lot_number">
                            {{  __('Lot number') }}
                        </x-label>
                        <x-input
                            id="lot_number" name="lot_number"
                            type="text" autocomplete="off"/>
                        @error('lot_number')
                            <span class="flex flex-grow w-full ro-error-panel inline p-4 ">
                                <span class="flex-2 icon mr-4"></span>
                                <p class="flex-grow text">{{ $message }}</p>
                            </span>
                        @enderror
                        <span class="flex flex-grow w-full ro-error-panel inline p-4 hidden">
                            <span class="flex-2 icon mr-4"></span>
                            <p class="flex-grow text"></p>
                        </span>
                    </div>

                    <div class="ro-form-field mt-4">
                        <x-label for="vaccination_number">
                            {{ __('Vaccination') }}
                        </x-label>
                        <div class="ro-select">
                            <select
                                id="vaccination_number" name="vaccination_number" autocomplete="off">
                                <option value="1" selected>{{ __('First') }}</option>
                                <option value="2">{{ __('Second') }}</option>
                            </select>
                        </div>
                        @error('vaccination_number')
                            <span class="flex flex-grow w-full ro-error-panel inline p-4 ">
                                <span class="flex-2 icon mr-4"></span>
                                <p class="flex-grow text">{{ $message }}</p>
                            </span>
                        @enderror
                        <span class="flex flex-grow w-full ro-error-panel inline p-4 hidden ">
                            <span class="flex-2 icon mr-4"></span>
                            <p class="flex-grow text"></p>
                        </span>
                    </div>

                    <div class="ro-form-field mt-4">
                        <x-label for="date_of_vaccination" >
                            {{ __('Date of injection') }}
                            <x-required class="text-ro-rood" />
                        </x-label>
                        <x-input
                            id="date_of_vaccination" name="date_of_vaccination"
                            type="date" autocomplete="off"
                            pattern="^([0-9]{4})-([0-9]{2})-([0-9]{2})$"
                            x-init="$el.value = new Date();" />
                        @error('date_of_vaccination')
                            <span class="flex flex-grow w-full ro-error-panel inline p-4 ">
                                <span class="flex-2 icon mr-4"></span>
                                <p class="flex-grow text">{{ $message }}</p>
                            </span>
                        @enderror
                        <span class="flex flex-grow w-full ro-error-panel inline p-4 hidden ">
                            <span class="flex-2 icon mr-4"></span>
                            <p class="flex-grow text"></p>
                        </span>
                    </div>

                    <div class="ro-form-field mt-4">
                        <x-label for="selection_criterion">
                            {{ __('Selection criterion') }}
                        </x-label>
                        <div class="ro-select">
                            <select
                                id="selection_criterion" name="selection_criterion">
                                <option value=""></option>
                                <option value="1">{{ __('Medisch') }}</option>
                                <option value="2">{{ __('Beroeps') }}</option>
                                <option value="3">{{ __('Leeftijd') }}</option>
                            </select>
                        </div>
                        @error('selection_criterion')
                            <span class="flex flex-grow w-full ro-error-panel inline p-4">
                                <span class="flex-2 icon mr-4"></span>
                                <p class="flex-grow text">{{ $message }}</p>
                            </span>
                        @enderror
                        <span class="flex flex-grow w-full ro-error-panel inline p-4 hidden">
                            <span class="flex-2 icon mr-4"></span>
                            <p class="flex-grow text"></p>
                        </span>
                    </div>

                    <div class="flex items-center justify-end mt-4">
                        <span class="flex flex-grow w-full ro-error-panel inline p-4 hidden " id="submitError">
                            <span class="flex-2 icon mr-4"></span>
                            <p class="flex-grow text">{{ __('The registration of the vaccination failed, please check the information in the form') }}</p>
                        </span>
                        <x-button type="submit" class="ml-4">
                            {{ __('Register') }}
                        </x-button>
                    </div>

            </form>
            @else
            <form
                id="register-vaccinations"
                class="bsn"
                name="register-vaccination"
                method="POST" action="{{ route(config('routes.vaccinations').'.store') }}"
                id="register-vaccination" autocomplete="off"
            >
                @csrf
                <input type="hidden" name="pubkey" id="pubkey" value="{{ config('crypto.pubkey_client') }}">
                <input type="hidden" name="validate_agb_code_route" value="{{ route(config('routes.vaccinations').'.validate') }}">
                <input type="hidden" name="js_detected" id="js_detected" value="0">
                <input type="hidden" name="source" id="source" value="web">
                <input type="hidden" name="row_number" id="row_number" value="">
                <input type="hidden" name="filename" id="filename" value="">
                <input type="hidden" name="vaccinationBatches" id="vaccinationBatches" value="{{ $vaccinationBatches->toJson() }}">
                <input type="hidden" name="vaccineProductNames" id="vaccineProductNames" value="{{ $vaccineProductNames->toJson() }}">
                @error('pubkey') <span class="text-ro-rood ">{{ $message }}</span>@enderror

                <p class="text-right text-sm text-ro-grijs-7" aria-hidden>* {{ __('required fields') }}</p>
                <div class="ro-content-panel mb-4">
                    <fieldset class="ro-form-field" aria-labelledby="registration-legend">
                        <div class="ro-label" id="registration-legend">
                            {{ __('Registration') }}
                            <x-required class="text-ro-rood" />
                        </div>
                        <ul id="type-switcher" name="type-switcher">
                            <div class="ro-label" id="registration-legend">
                                <strong>{{ __('No opt-in') }}</strong>
                            </div>
                            <li>
                                <input type="radio" name="type" id="type-no-opt-in" value="no-opt-in" class="ro-radio">
                                <label for="type-no-opt-in" class="pl-2">{{ __('No opt-in') }}</label>
                            </li>
                            <li>
                                <input type="radio" name="type" id="type-bescas" value="bescas" class="ro-radio">
                                <label for="type-bescas" class="pl-2">{{ __('BES and CBA islands') }}</label>
                            </li>
                            <br />
                            <div class="ro-label" id="registration-legend">
                                <strong>{{ __('Opt-in allowed') }}</strong>
                            </div>
                            <li>
                                <input type="radio" name="type" checked id="type-bsn" value="bsn" class="ro-radio">
                                <label for="type-bsn" class="pl-2"> {{ __('BSN') }}</label>
                            </li>
                            <li>
                                <input type="radio" name="type" id="type-zorgnummer" value="zorgnummer" class="ro-radio">
                                <label for="type-zorgnummer" class="pl-2">{{ __('COA healtcare number') }}</label>
                            </li>
                            <li>
                                <input type="radio" name="type" id="type-sedula" value="sedula" class="ro-radio">
                                <label for="type-sedula" class="pl-2">{{ __('Sedula') }}</label>
                            </li>
                            <input type="hidden" id="type"/>
                            @error('type')
                            <span class="flex flex-grow w-full ro-error-panel inline p-4">
                                <span class="flex-2 icon mr-4"></span>
                                <p class="flex-grow text">{{ $message }}</p>
                            </span>
                            @enderror
                            <span class="flex flex-grow w-full ro-error-panel inline p-4 hidden">
                                <span class="flex-2 icon mr-4"></span>
                                <p class="flex-grow text"></p>
                            </span>
                        </ul>
                    </fieldset>

                    <div class="ro-form-field mt-4" id="sedula-field">
                        <x-label for="sedula">
                            {{ __('Sedula field') }}
                            <x-required class="text-ro-rood"/>
                        </x-label>
                        <x-input
                            id="sedula" name="sedula" type="text" inputmode="numeric"
                            minlength="8" maxlength="9"
                            pattern="[0-9]{8,9}" title="{{ __('Numeric sedula 9 digits') }}"
                            autofocus autocomplete="off"/>
                        @error('bsn')
                            <span class="flex flex-grow w-full ro-error-panel inline p-4 hidden">
                                <span class="flex-2 icon mr-4"></span>
                                <p class="flex-grow text">{{ $message }}</p>
                            </span>
                        @enderror
                        <span class="flex flex-grow w-full ro-error-panel inline p-4 hidden">
                            <span class="flex-2 icon mr-4"></span>
                            <p class="flex-grow text"></p>
                        </span>
                    </div>

                    <div class="ro-form-field mt-4" id="bsn-field">
                        <x-label for="bsn">
                            {{ __('BSN') }}
                            <x-required class="text-ro-rood bsn-required"/>
                        </x-label>
                        <x-input
                            id="bsn" name="bsn" type="text" inputmode="numeric"
                            minlength="8" maxlength="9"
                            pattern="[0-9]{8,9}" title="{{ __('Numeric BSN, 8 or 9 digits, no spaces or dots.') }}"
                            autofocus autocomplete="off"/>
                        @error('bsn')
                            <span class="flex flex-grow w-full ro-error-panel inline p-4 hidden">
                                <span class="flex-2 icon mr-4"></span>
                                <p class="flex-grow text">{{ $message }}</p>
                            </span>
                        @enderror
                        <span class="flex flex-grow w-full ro-error-panel inline p-4 hidden">
                            <span class="flex-2 icon mr-4"></span>
                            <p class="flex-grow text"></p>
                        </span>
                    </div>

                    <div class="ro-form-field mt-4" id="zorgnummer-field">
                        <x-label for="zorgnummer">
                            {{ __('COA healtcare number') }}
                            <x-required class="text-ro-rood" />
                        </x-label>
                        <x-input
                            id="zorgnummer" name="zorgnummer"
                            type="text" autocomplete="off"/>
                        @error('zorgnummer')
                            <span class="flex flex-grow w-full ro-error-panel inline p-4 ">
                                <span class="flex-2 icon mr-4"></span>
                                <p class="flex-grow text">{{ $message }}</p>
                            </span>
                        @enderror
                        <span class="flex flex-grow w-full ro-error-panel inline p-4 hidden ">
                            <span class="flex-2 icon mr-4"></span>
                            <p class="flex-grow text"></p>
                        </span>
                    </div>

                    <div class="ro-form-field mt-4 sedula-field">
                        <x-label for="date_of_birth_sedula" >
                            {{ __('Date of birth') }}
                            <x-required class="text-ro-rood" />
                        </x-label>
                        <x-input
                            id="date_of_birth_sedula" name="date_of_birth_sedula"
                            type="date" autocomplete="off"
                            pattern="^([0-9]{4})-([0-9]{2})-([0-9]{2})$"
                            x-init="$el.value = new Date();" />
                        @error('date_of_birth')
                            <span class="flex flex-grow w-full ro-error-panel inline p-4 ">
                                <span class="flex-2 icon mr-4"></span>
                                <p class="flex-grow text">{{ $message }}</p>
                            </span>
                        @enderror
                        <span class="flex flex-grow w-full ro-error-panel inline p-4 hidden ">
                            <span class="flex-2 icon mr-4"></span>
                            <p class="flex-grow text"></p>
                        </span>
                    </div>

                    <div class="ro-form-field mt-4 no-sedula-field">
                        <x-label for="date_of_birth">
                            {{ __('Year of birth') }}
                            <x-required class="text-ro-rood no-opt-in-field no-bescas-field" />
                        </x-label>
                        <x-input
                            id="date_of_birth" name="date_of_birth" autocomplete="off"
                            pattern="^(19|20)[0-9]{2}$" title="{{ __('Year of Birth, between 1900 and current year. YYYY format.') }}" />
                        @error('date_of_birth')
                            <span class="flex flex-grow w-full ro-error-panel inline p-4 ">
                                <span class="flex-2 icon mr-4"></span>
                                <p class="flex-grow text">{{ $message }}</p>
                            </span>
                        @enderror
                        <span class="flex flex-grow w-full ro-error-panel inline p-4 hidden">
                            <span class="flex-2 icon mr-4"></span>
                            <p class="flex-grow text"></p>
                        </span>
                    </div>

                    <div class="ro-form-field mt-4" class="sedula-field">
                        <x-label for="first_name">
                            {{ __('First name') }}
                            <x-required class="text-ro-rood" />
                        </x-label>
                        <x-input
                            id="first_name" name="first_name"
                            type="text" autocomplete="off"/>
                        @error('first_name')
                            <span class="flex flex-grow w-full ro-error-panel inline p-4 ">
                                <span class="flex-2 icon mr-4"></span>
                                <p class="flex-grow text">{{ $message }}</p>
                            </span>
                        @enderror
                        <span class="flex flex-grow w-full ro-error-panel inline p-4 hidden">
                            <span class="flex-2 icon mr-4"></span>
                            <p class="flex-grow text"></p>
                        </span>
                    </div>

                    <div class="ro-form-field mt-4" class="sedula-field">
                        <x-label for="prefix_surname">
                            {{ __('Prefix surname') }}
                            <x-required class="text-ro-rood no-opt-in-field no-bescas-field no-sedula-field " />
                        </x-label>
                        <x-input
                            id="prefix_surname" name="prefix_surname"
                            type="text" autocomplete="off"/>
                        @error('prefix_surname')
                            <span class="flex flex-grow w-full ro-error-panel inline p-4 ">
                                <span class="flex-2 icon mr-4"></span>
                                <p class="flex-grow text">{{ $message }}</p>
                            </span>
                        @enderror
                        <span class="flex flex-grow w-full ro-error-panel inline p-4 hidden">
                            <span class="flex-2 icon mr-4"></span>
                            <p class="flex-grow text"></p>
                        </span>
                    </div>

                    <div class="ro-form-field mt-4" class="sedula-field no-opt-in-field">
                        <x-label for="surname">
                            {{ __('Surname') }}
                            <x-required class="text-ro-rood no-opt-in-field no-bescas-field" />
                        </x-label>
                        <x-input
                            id="surname" name="surname"
                            type="text" autocomplete="off"/>
                        @error('surname')
                            <span class="flex flex-grow w-full ro-error-panel inline p-4 ">
                                <span class="flex-2 icon mr-4"></span>
                                <p class="flex-grow text">{{ $message }}</p>
                            </span>
                        @enderror
                        <span class="flex flex-grow w-full ro-error-panel inline p-4 hidden">
                            <span class="flex-2 icon mr-4"></span>
                            <p class="flex-grow text"></p>
                        </span>
                    </div>

                    <div class="ro-form-field mt-4 sedula-field">
                        <x-label for="island_code">
                            {{  __('Island code') }}
                            <x-required class="text-ro-rood" />
                        </x-label>
                        <div class="ro-select">
                            <select
                                name="island_code">
                                <option value=""></option>
                                <option value="3001">Aruba</option>
                                <option value="3002">Bonaire</option>
                                <option value="3003">Curaçao</option>
                                <option value="3004">Saba</option>
                                <option value="3005">St. Eustatius</option>
                                <option value="3006">St. Maarten</option>
                                <option value="0000">Onbekend</option>
                            </select>
                        </div>
                        @error('island_code')
                            <span class="flex flex-grow w-full ro-error-panel inline p-4">
                                <span class="flex-2 icon mr-4"></span>
                                <p class="flex-grow text">{{ $message }}</p>
                            </span>
                        @enderror
                        <span class="flex flex-grow w-full ro-error-panel inline p-4 hidden">
                            <span class="flex-2 icon mr-4"></span>
                            <p class="flex-grow text"></p>
                        </span>
                    </div>

                    <div class="ro-form-field mt-4 no-bescas-field">
                        <x-label for="location">
                            {{  __('Location') }}
                            <x-required class="text-ro-rood no-bsn-field" />
                        </x-label>

                        <x-input
                            id="location" name="location"
                            type="text" autocomplete="off"/>
                        @error('location')
                            <span class="flex flex-grow w-full ro-error-panel inline p-4">
                                <span class="flex-2 icon mr-4"></span>
                                <p class="flex-grow text">{{ $message }}</p>
                            </span>
                        @enderror
                        <span class="flex flex-grow w-full ro-error-panel inline p-4 hidden">
                            <span class="flex-2 icon mr-4"></span>
                            <p class="flex-grow text"></p>
                        </span>
                    </div>

                    <div class="ro-form-field mt-4 bescas-field">
                        <x-label for="location_bescas">
                            {{  __('Location') }}
                            <x-required class="text-ro-rood" />
                        </x-label>
                        <div class="ro-select">
                            <select
                                name="location_bescas">
                                <option value=""></option>
                                <option value="AR">Aruba</option>
                                <option value="BO">Bonaire</option>
                                <option value="CU">Curaçao</option>
                                <option value="SA">Saba</option>
                                <option value="SE">St. Eustatius</option>
                                <option value="SM">St. Maarten</option>
                            </select>
                        </div>
                        @error('location')
                            <span class="flex flex-grow w-full ro-error-panel inline p-4">
                                <span class="flex-2 icon mr-4"></span>
                                <p class="flex-grow text">{{ $message }}</p>
                            </span>
                        @enderror
                        <span class="flex flex-grow w-full ro-error-panel inline p-4 hidden">
                            <span class="flex-2 icon mr-4"></span>
                            <p class="flex-grow text"></p>
                        </span>
                    </div>

                    <div class="ro-form-field mt-4 sedula-field">
                        <x-label for="location">
                            {{  __('Streetname') }}
                            <x-required class="text-ro-rood no-bsn-field" />
                        </x-label>

                        <x-input
                            id="street_name" name="street_name"
                            type="text" autocomplete="off"/>
                        @error('street_name')
                            <span class="flex flex-grow w-full ro-error-panel inline p-4">
                                <span class="flex-2 icon mr-4"></span>
                                <p class="flex-grow text">{{ $message }}</p>
                            </span>
                        @enderror
                        <span class="flex flex-grow w-full ro-error-panel inline p-4 hidden">
                            <span class="flex-2 icon mr-4"></span>
                            <p class="flex-grow text"></p>
                        </span>
                    </div>

                    <div class="ro-form-field mt-4">
                        <x-label for="date_of_vaccination" >
                            {{ __('Date of injection') }}
                            <x-required class="text-ro-rood" />
                        </x-label>
                        <x-input
                            id="date_of_vaccination" name="date_of_vaccination"
                            type="date" autocomplete="off"
                            pattern="^([0-9]{4})-([0-9]{2})-([0-9]{2})$"
                            x-init="$el.value = new Date();" />
                        @error('date_of_vaccination')
                            <span class="flex flex-grow w-full ro-error-panel inline p-4 ">
                                <span class="flex-2 icon mr-4"></span>
                                <p class="flex-grow text">{{ $message }}</p>
                            </span>
                        @enderror
                        <span class="flex flex-grow w-full ro-error-panel inline p-4 hidden ">
                            <span class="flex-2 icon mr-4"></span>
                            <p class="flex-grow text"></p>
                        </span>
                    </div>

                    <div class="ro-form-field mt-4">
                        <x-label for="vaccine_name">
                            {{  __('Vaccine name') }}
                            <x-required class="text-ro-rood" />
                        </x-label>
                        <div class="ro-select">
                            <select
                                id="vaccine_name" name="vaccine_name" autocomplete="off">
                                @foreach ($vaccineProductNames as $vaccin)
                                    <option value="{{ $vaccin }}">{{ $vaccin }}</option>
                                    {{ $vaccin }}
                                @endforeach
                            </select>
                        </div>
                        @error('vaccine_name')
                            <span class="flex flex-grow w-full ro-error-panel inline p-4 ">
                                <span class="flex-2 icon mr-4"></span>
                                <p class="flex-grow text">{{ $message }}</p>
                            </span>
                        @enderror
                        <span class="flex flex-grow w-full ro-error-panel inline p-4 hidden">
                            <span class="flex-2 icon mr-4"></span>
                            <p class="flex-grow text"></p>
                        </span>
                    </div>

                    <div class="ro-form-field mt-4">
                        <x-label for="lot_number">
                            {{  __('Lot number') }}
                            <x-required class="text-ro-rood" />
                        </x-label>
                        <x-input
                            id="lot_number" name="lot_number"
                            type="text" autocomplete="off"/>
                        @error('lot_number')
                            <span class="flex flex-grow w-full ro-error-panel inline p-4 ">
                                <span class="flex-2 icon mr-4"></span>
                                <p class="flex-grow text">{{ $message }}</p>
                            </span>
                        @enderror
                        <span class="flex flex-grow w-full ro-error-panel inline p-4 hidden">
                            <span class="flex-2 icon mr-4"></span>
                            <p class="flex-grow text"></p>
                        </span>
                    </div>

                    <div class="ro-form-field mt-4">
                        <x-label for="vaccination_number">
                            {{ __('Vaccination') }}
                            <x-required class="text-ro-rood" />
                        </x-label>
                        <div class="ro-select">
                            <select
                                id="vaccination_number" name="vaccination_number" autocomplete="off">
                                <option value="1" selected>{{ __('First') }}</option>
                                <option value="2">{{ __('Second') }}</option>
                            </select>
                        </div>
                        @error('vaccination_number')
                            <span class="flex flex-grow w-full ro-error-panel inline p-4 ">
                                <span class="flex-2 icon mr-4"></span>
                                <p class="flex-grow text">{{ $message }}</p>
                            </span>
                        @enderror
                        <span class="flex flex-grow w-full ro-error-panel inline p-4 hidden ">
                            <span class="flex-2 icon mr-4"></span>
                            <p class="flex-grow text"></p>
                        </span>
                    </div>

                    <div class="ro-form-field mt-4 no-bescas-field">
                        <x-label for="agb_code">
                            {{ __('AGB') }}
                        </x-label>

                        <x-input
                            id="agb_code" name="agb_code"
                            maxlength="8"
                            type="number" min="0" autocomplete="off"/>
                        @error('agb_code')
                            <span class="flex flex-grow w-full ro-error-panel inline p-4">
                                <span class="flex-2 icon mr-4"></span>
                                <p class="flex-grow text">{{ $message }}</p>
                            </span>
                        @enderror
                        <span class="hidden ro-error-panel">
                            <div class="flex w-full ro-error-panel inline p-4">
                                <span class="flex-2 icon mr-4"></span>
                                <p class="flex text"></p>
                            </div>

                        </span>
                    </div>

                    <div class="ro-form-field mt-4 no-bescas-field">
                        <div class="flex-2 pb-2">
                            <input type="checkbox" id="allow_agb_code" name="allow_agb_code" class="mr-4">
                            {{ __('Yes, enter this AGB code') }} {{ config('app.name') }}
                        </div>
                    </div>

                    <div class="ro-form-field mt-4">
                        <x-label for="applicator">
                            {{ __('Applicator') }}
                        </x-label>

                        <x-input
                            id="applicator" name="applicator"
                            type="text" autocomplete="off"/>
                        @error('applicator')
                            <span class="flex flex-grow w-full ro-error-panel inline p-4">
                                <span class="flex-2 icon mr-4"></span>
                                <p class="flex-grow text">{{ $message }}</p>
                            </span>
                        @enderror
                        <span class="flex flex-grow w-full ro-error-panel inline p-4 hidden">
                            <span class="flex-2 icon mr-4"></span>
                            <p class="flex-grow text"></p>
                        </span>
                    </div>

                    <div class="ro-form-field mt-4">
                        <x-label for="applicator_function">
                            {{ __('Applicator function') }}
                        </x-label>

                        <x-input
                            id="applicator_function" name="applicator_function"
                            type="text" autocomplete="off"/>
                        @error('applicator_function')
                            <span class="flex flex-grow w-full ro-error-panel inline p-4">
                                <span class="flex-2 icon mr-4"></span>
                                <p class="flex-grow text">{{ $message }}</p>
                            </span>
                        @enderror
                        <span class="flex flex-grow w-full ro-error-panel inline p-4 hidden">
                            <span class="flex-2 icon mr-4"></span>
                            <p class="flex-grow text"></p>
                        </span>
                    </div>

                    <div class="ro-form-field mt-4 no-bescas-field">
                        <x-label for="selection_criterion">
                            {{ __('Selection criterion') }}
                        </x-label>
                        <div class="ro-select">
                            <select
                                id="selection_criterion" name="selection_criterion">
                                <option value=""></option>
                                <option value="1">{{ __('Medisch') }}</option>
                                <option value="2">{{ __('Beroeps') }}</option>
                                <option value="3">{{ __('Leeftijd') }}</option>
                            </select>
                        </div>
                        @error('selection_criterion')
                            <span class="flex flex-grow w-full ro-error-panel inline p-4">
                                <span class="flex-2 icon mr-4"></span>
                                <p class="flex-grow text">{{ $message }}</p>
                            </span>
                        @enderror
                        <span class="flex flex-grow w-full ro-error-panel inline p-4 hidden">
                            <span class="flex-2 icon mr-4"></span>
                            <p class="flex-grow text"></p>
                        </span>
                    </div>

                    <div class="ro-form-field mt-4">
                        <x-label for="note">
                            {{ __('Note') }}
                        </x-label>
                        <textarea
                            id="note" name="note" class="to-textarea" autocomplete="off"></textarea>
                        @error('note')
                            <span class="flex flex-grow w-full ro-error-panel inline p-4">
                                <span class="flex-2 icon mr-4"></span>
                                <p class="flex-grow text">{{ $message }}</p>
                            </span>
                        @enderror
                        <span class="flex flex-grow w-full ro-error-panel inline p-4 hidden">
                            <span class="flex-2 icon mr-4"></span>
                            <p class="flex-grow text"></p>
                        </span>
                    </div>

                    <div class="flex items-center justify-end mt-4">
                        <span class="flex flex-grow w-full ro-error-panel inline p-4 hidden " id="submitError">
                            <span class="flex-2 icon mr-4"></span>
                            <p class="flex-grow text">{{ __('The registration of the vaccination failed, please check the information in the form') }}</p>
                        </span>
                        <x-button class="ml-4">
                            {{ __('Register') }}
                        </x-button>
                    </div>
                </div>
            </form>
            @endif
        </div>
    </div>
</x-app-layout>
