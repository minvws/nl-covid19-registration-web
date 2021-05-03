<x-app-layout>
    <section class="form-view">
        <div>
            <h1>{{ __('Register vaccination') }}</h1>
            @if(config('app.mode') != 'ZKVI')
            <a href="{{ route(config('routes.vaccinations').'.import') }}" class="ro-tekst-button">
                {{ __('Import CSV') }}
            </a>
            @endif

            @if(config('app.mode') == 'ZKVI')
            <form
                class="dossier"
                id="import-dossier-vaccination"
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
                @error('pubkey') <p class="error">{{ $message }}</span>@enderror

                <p class="error hidden" id="submitError">
                    {{ __('The registration of the vaccination failed, please check the information in the form') }}
                </p>

                <fieldset>
                    <legend id="registration-legend">{{ __('QR scan') }}</legend>

                    <div>
                        <label for="qr_code">{{ __('QR scan') }}</label>
                        <div>
                            <textarea id="qr_code" name="qr_code"></textarea>
                            @error('qr_code')
                                <p class="error">{{ $message }}</p>
                            @enderror
                            <p class="error hidden"></p>
                        </div>
                    </div>

                    <div>
                        <label>{{  __('Name') }}</label>
                        <div>
                            <div id="confirm_name"></div>
                            <p class="error hidden"></p>
                        </div>
                    </div>
                </fieldset>

                <fieldset>
                    <legend>{{ __('Or manual entry') }}</legend>

                    <div>
                        <label for="dossier_id">{{ __('Dossier ID') }}</label>
                        <div>
                            <input id="dossier_id" name="dossier_id"></input>
                            @error('dossier_id')
                                <p class="error">{{ $message }}</p>
                            @enderror
                            <p class="error hidden"></p>
                        </div>
                    </div>

                    <div>
                        <label for="vaccine_name">{{  __('Vaccine name') }}</label>
                        <div>
                            <x-required />
                            <select id="vaccine_name" name="vaccine_name" required>
                                @foreach ($vaccineProductNames as $vaccin)
                                    <option value="{{ $vaccin }}">{{ $vaccin }}</option>
                                    {{ $vaccin }}
                                @endforeach
                            </select>
                            @error('vaccine_name')
                                <p class="error">{{ $message }}</p>
                            @enderror
                            <p class="error hidden"></p>
                        </div>
                    </div>

                    <div>
                        <label for="lot_number">{{  __('Lot number') }}</label>
                        <div>
                            <x-required />
                            <input id="lot_number" name="lot_number" type="text" required />
                            @error('lot_number')
                                <p class="error">{{ $message }}</p>
                            @enderror
                            <p class="error hidden"></p>
                        </div>
                    </div>


                    <div>
                        <label for="date_of_vaccination" >{{ __('Date of injection') }}</label>
                        <div>
                            <x-required />
                            <input
                                id="date_of_vaccination"
                                name="date_of_vaccination"
                                type="date"
                                pattern="^([0-9]{4})-([0-9]{2})-([0-9]{2})$"
                                required
                            />
                            @error('date_of_vaccination')
                                <p class="error">{{ $message }}</p>
                            @enderror
                            <p class="error hidden"></p>
                        </div>
                    </div>
                </fieldset>

                <x-button type="submit">{{ __('Register') }}</x-button>
            </form>
            @else
            <form
                class="bsn"
                id="register-vaccination"
                name="register-vaccination"
                method="POST"
                action="{{ route(config('routes.vaccinations').'.store') }}"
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
                @error('pubkey') <p class="error">{{ $message }}</p>@enderror

                <p class="error hidden" id="submitError">
                    {{ __('The registration of the vaccination failed, please check the information in the form') }}
                </p>

                <fieldset aria-labelledby="registration-legend" id="type-switcher" name="type-switcher">
                    <legend id="registration-legend">{{ __('Registration') }}</legend>

                    <div>
                        <label>{{ __('No opt-in') }}</label>
                        <div>
                            <div>
                                <input type="radio" name="type" id="type-no-opt-in" value="no-opt-in">
                                <label for="type-no-opt-in">{{ __('No opt-in') }}</label>
                            </div>

                            <div>
                                <input type="radio" name="type" id="type-bescas" value="bescas">
                                <label for="type-bescas">{{ __('BES and CBA islands') }}</label>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label>{{ __('Opt-in allowed') }}</label>
                        <div>
                            <div>
                                <input type="radio" name="type" checked id="type-bsn" value="bsn">
                                <label for="type-bsn"> {{ __('BSN') }}</label>
                            </div>

                            <div>
                                <input type="radio" name="type" id="type-zorgnummer" value="zorgnummer">
                                <label for="type-zorgnummer">{{ __('COA healtcare number') }}</label>
                            </div>

                            <div>
                                <input type="radio" name="type" id="type-sedula" value="sedula">
                                <label for="type-sedula">{{ __('Sedula') }}</label>
                            </div>
                        </div>
                    </div>

                    <div>
                        <input type="hidden" id="type"/>
                        @error('type')
                        <p class="error">{{ $message }}</p>
                        @enderror
                        <p class="error hidden"></p>
                    </div>
                </fieldset>

                <div class="sedula-field" id="sedula-field">
                    <label for="sedula">{{ __('Sedula field') }}</label>
                    <div>
                        <x-required />
                        <input
                            id="sedula"
                            name="sedula"
                            type="text"
                            inputmode="numeric"
                            minlength="8"
                            maxlength="9"
                            pattern="[0-9]{8,9}"
                            title="{{ __('Numeric sedula 9 digits') }}"
                            autofocus
                        />
                        @error('bsn')
                            <p class="error">{ $message }}</p>
                        @enderror
                        <p class="error hidden"></p>
                    </div>
                </div>

                <div class="bescas-field bsn-field" id="bsn-field">
                    <label for="bsn">{{ __('BSN') }}</label>
                    <div>
                        <x-required />
                        <input
                            id="bsn"
                            name="bsn"
                            type="text"
                            inputmode="numeric"
                            minlength="8"
                            maxlength="9"
                            pattern="[0-9]{8,9}"
                            title="{{ __('Numeric BSN, 8 or 9 digits, no spaces or dots.') }}"
                            autofocus
                        />
                        @error('bsn')
                            <p class="error">{{ $message }}</p>
                        @enderror
                        <p class="error hidden"></p>
                    </div>
                </div>

                <div class="coa-number-field sedula-field" id="zorgnummer-field">
                    <label for="zorgnummer">{{ __('COA healtcare number') }}</label>
                    <div>
                        <x-required />
                        <input id="zorgnummer" name="zorgnummer" type="text" />
                        @error('zorgnummer')
                            <p class="error">{{ $message }}</p>
                        @enderror
                        <p class="error hidden"></p>
                    </div>
                </div>

                <div class="sedula-field">
                    <label for="date_of_birth_sedula" >{{ __('Date of birth') }}</label>
                    <div>
                        <x-required />
                        <input
                            id="date_of_birth_sedula"
                            name="date_of_birth_sedula"
                            type="date"
                            pattern="^([0-9]{4})-([0-9]{2})-([0-9]{2})$"
                        />
                        @error('date_of_birth')
                            <p class="error">{{ $message }}</p>
                        @enderror
                        <p class="error hidden"></p>
                    </div>
                </div>

                <div class="no-opt-in-field bescas-field bsn-field coa-number-field">
                    <label for="date_of_birth">{{ __('Year of birth') }}</label>
                    <div>
                        <x-required />
                        <input
                            id="date_of_birth"
                            name="date_of_birth"
                            pattern="^(19|20)[0-9]{2}$"
                            title="{{ __('Year of Birth, between 1900 and current year. YYYY format.') }}"
                        />
                        @error('date_of_birth')
                            <p class="error">{{ $message }}</p>
                        @enderror
                        <p class="error hidden"></p>
                    </div>
                </div>

                <div class="sedula-field">
                    <label for="first_name">{{ __('First name') }}</label>
                    <div>
                        <x-required />
                        <input id="first_name" name="first_name" type="text" />
                        @error('first_name')
                            <p class="error">{{ $message }}</p>
                        @enderror
                        <p class="error hidden"></p>
                    </div>
                </div>

                <div class="sedula-field">
                    <label for="prefix_surname">{{ __('Prefix surname') }}</label>
                    <div>
                        <x-required />
                        <input id="prefix_surname" name="prefix_surname" type="text"/>
                        @error('prefix_surname')
                            <p class="error">{{ $message }}</p>
                        @enderror
                        <p class="error hidden"></p>
                    </div>
                </div>

                <div>
                    <label for="surname">{{ __('Surname') }}</label>
                    <div>
                        <x-required />
                        <input id="surname" name="surname" type="text" />
                        @error('surname')
                            <p class="error">{{ $message }}</p>
                        @enderror
                        <p class="error hidden"></p>
                    </div>
                </div>

                <div class="sedula-field">
                    <label for="island_code">{{  __('Island code') }}</label>
                    <div>
                        <x-required />
                        <select name="island_code">
                            <option value=""></option>
                            <option value="3001">Aruba</option>
                            <option value="3002">Bonaire</option>
                            <option value="3003">Curaçao</option>
                            <option value="3004">Saba</option>
                            <option value="3005">St. Eustatius</option>
                            <option value="3006">St. Maarten</option>
                            <option value="0000">Onbekend</option>
                        </select>
                        @error('island_code')
                            <p class="error">{{ $message }}</p>
                        @enderror
                        <p class="error hidden"></p>
                    </div>
                </div>

                <div class="no-opt-in-field bsn-field coa-number-field">
                    <label for="location">{{  __('Location') }}</label>
                    <div>
                        <x-required />
                        <input id="location" name="location" type="text" />
                        @error('location')
                            <p class="error">{{ $message }}</p>
                        @enderror
                        <p class="error hidden"></p>
                    </div>
                </div>

                <div class="bescas-field">
                    <label for="location_bescas">{{  __('Location') }}</label>
                    <div>
                        <x-required />
                        <select name="location_bescas">
                            <option value=""></option>
                            <option value="AR">Aruba</option>
                            <option value="BO">Bonaire</option>
                            <option value="CU">Curaçao</option>
                            <option value="SA">Saba</option>
                            <option value="SE">St. Eustatius</option>
                            <option value="SM">St. Maarten</option>
                        </select>
                        @error('location')
                            <p class="error">{{ $message }}</p>
                        @enderror
                        <p class="error hidden"></p>
                    </div>
                </div>

                <div class="sedula-field">
                    <label for="location">{{  __('Streetname') }}</label>
                    <div>
                        <x-required />
                        <input id="street_name" name="street_name" type="text" />
                        @error('street_name')
                            <p class="error">{{ $message }}</p>
                        @enderror
                        <p class="error hidden"></p>
                    </div>
                </div>

                <div>
                    <label for="date_of_vaccination" >{{ __('Date of injection') }}</label>
                    <div>
                        <x-required />
                        <input
                            id="date_of_vaccination"
                            name="date_of_vaccination"
                            type="date" autocomplete="off"
                            pattern="^([0-9]{4})-([0-9]{2})-([0-9]{2})$"
                        />
                        @error('date_of_vaccination')
                            <p class="error">{{ $message }}</p>
                        @enderror
                        <p class="error hidden"></p>
                    </div>
                </div>

                <div>
                    <label for="vaccine_name">{{  __('Vaccine name') }}</label>
                    <div>
                        <select id="vaccine_name" name="vaccine_name">
                            @foreach ($vaccineProductNames as $vaccin)
                                <option value="{{ $vaccin }}">{{ $vaccin }}</option>
                                {{ $vaccin }}
                            @endforeach
                        </select>
                        @error('vaccine_name')
                            <p class="error">{{ $message }}</p>
                        @enderror
                        <p class="error hidden"></p>
                    </div>
                </div>

                <div>
                    <label for="lot_number">{{  __('Lot number') }}</label>
                    <div>
                        <x-required />
                        <input id="lot_number" name="lot_number" type="text" />
                        @error('lot_number')
                            <p class="error">{{ $message }}</p>
                        @enderror
                        <p class="error hidden"></p>
                    </div>
                </div>

                <div>
                    <label for="vaccination_number">{{ __('Vaccination') }}</label>
                    <div>
                        <x-required />
                        <select id="vaccination_number" name="vaccination_number">
                            <option value="1" selected>{{ __('First') }}</option>
                            <option value="2">{{ __('Second') }}</option>
                        </select>

                        @error('vaccination_number')
                            <p class="error">{{ $message }}</p>
                        @enderror
                        <p class="error hidden"></p>
                    </div>
                </div>

                <div>
                    <label for="agb_code">{{ __('AGB') }}</label>
                    <div>
                        <input
                            id="agb_code"
                            name="agb_code"
                            maxlength="8"
                            type="number"
                            min="0"
                        />
                        @error('agb_code')
                            <p class="error">{{ $message }}</p>
                        @enderror
                        <p class="error hidden"></p>
                    </div>
                </div>

                <div>
                    <input type="checkbox" id="allow_agb_code" name="allow_agb_code">
                    <label>{{ __('Yes, enter this AGB code') }} {{ config('app.name') }}</label>
                </div>

                <div>
                    <label for="applicator">{{ __('Applicator') }}</label>
                    <div>
                        <input id="applicator" name="applicator" type="text" />
                        @error('applicator')
                            <p class="error">{{ $message }}</p>
                        @enderror
                        <p class="error hidden"></p>
                    </div>
                </div>

                <div>
                    <label for="applicator_function">{{ __('Applicator function') }}</label>
                    <div>
                        <input id="applicator_function" name="applicator_function" type="text" />
                        @error('applicator_function')
                            <p class="error">{{ $message }}</p>
                        @enderror
                        <p class="error hidden"></p>
                    </div>
                </div>

                <div>
                    <label for="selection_criterion">{{ __('Selection criterion') }}</label>
                    <div>
                        <select id="selection_criterion" name="selection_criterion">
                            <option value=""></option>
                            <option value="1">{{ __('Medisch') }}</option>
                            <option value="2">{{ __('Beroeps') }}</option>
                            <option value="3">{{ __('Leeftijd') }}</option>
                        </select>
                        @error('selection_criterion')
                            <p class="error">{{ $message }}</p>
                        @enderror
                        <p class="error hidden"></p>
                    </div>
                </div>

                <div>
                    <label for="note">{{ __('Note') }}</label>
                    <div>
                        <textarea id="note" name="note"></textarea>
                        @error('note')
                            <p class="error">{{ $message }}</p>
                        @enderror
                        <p class="error hidden"></p>
                    </div>
                </div>

                <x-button type="submit">{{ __('Register') }}</x-button>
            </form>
            @endif
        </div>
    </div>
</x-app-layout>
