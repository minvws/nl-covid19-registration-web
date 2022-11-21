<x-app-layout>
    <section class="form-view">
        <div>
            <h1>{{ __('Register vaccination') }}</h1>
            @if(config('app.feat_vaccination_import'))
            <a href="{{ route('vaccinations.import') }}" class="ro-tekst-button">
                {{ __('Import CSV') }}
            </a>
            @endif

            <p class="explanation">
                {{ __('We have updated the registration form. If you want to use the old form,') }} <a href="{{ route('vaccinations.create-old') }}" target="_blank" rel="noreferrer">{{ __('click here') }}</a>.
            </p>

            <form
                class="bsn horizontal-view"
                id="register-vaccination-new"
                name="register-vaccination-new"
                method="POST"
                action="{{ route('vaccinations.store') }}"
                autocomplete="off"
                data-vaccination-numbers-available="{{ implode(',', range(0, config('vaccination-numbers.available'))) }}"
                data-vaccination-booster-numbers-available="{{ implode(',', range(1, config('vaccination-numbers.boosters_available'))) }}"
            >
                <input type="hidden" name="pubkey" id="pubkey" value="{{ config('crypto.pubkey_client') }}">
                <input type="hidden" name="validate_agb_code_route" value="{{ route('vaccinations.validate') }}">
                <input type="hidden" name="js_detected" id="js_detected" value="0">
                <input type="hidden" name="source" id="source" value="web">
                <input type="hidden" name="row_number" id="row_number" value="">
                <input type="hidden" name="filename" id="filename" value="">
                <input type="hidden" name="vaccinationBatches" id="vaccinationBatches" value="{{ $vaccinationBatches->toJson() }}">
                <input type="hidden" name="vaccineProductNames" id="vaccineProductNames" value="{{ $vaccineProductNames->toJson() }}">
                <input type="hidden" name="selection_criterion" id="selection_criterion" value="">
                @error('pubkey') <p class="error">{{ $message }}</p>@enderror

                <p class="error hidden" id="submitError">
                    {{ __('The registration of the vaccination failed, please check the information in the form') }}
                </p>

                <fieldset aria-labelledby="registration-legend">
                    <legend id="registration-legend">{{ __('Registration') }}</legend>

                    <fieldset class="grouped-choice-list" id="type-share-with-rivm-switcher">
                        <legend>{{ __('Permission to share data with RIVM') }}</legend>
                        <div>
                            <div>
                                <input type="radio" name="share_with_rivm" id="share-with-rivm-type-yes" value="yes" required>
                                <label for="share-with-rivm-type-yes">{{ __('Yes') }}</label>
                            </div>
                            <div>
                                <input type="radio" name="share_with_rivm" id="share-with-rivm-type-bescas" value="bescas">
                                <label for="share-with-rivm-type-bescas">{{ __('No') }}, {{ __('BES and CBA islands') }}</label>
                            </div>
                            <div>
                                <input type="radio" name="share_with_rivm" id="share-with-rivm-type-no-opt-in" value="no-opt-in">
                                <label for="share-with-rivm-type-no-opt-in">{{ __('No') }}</label>
                            </div>
                        </div>
                    </fieldset>

                    <fieldset class="grouped-choice-list hidden" id="type-switcher">
                        <legend>{{ __('Type of identification') }}</legend>
                        <div>
                            <div class="hidden">
                                <input type="radio" checked name="type" id="type_no-opt-in" value="no-opt-in">
                                <label for="type_no-opt-in">{{ __('No opt-in') }}</label>
                            </div>

                            <div class="hidden">
                                <input type="radio" name="type" id="type_bescas" value="bescas">
                                <label for="type_bescas">{{ __('BES and CBA islands') }}</label>
                            </div>

                            <div>
                                <input type="radio" name="type" id="type_bsn" value="bsn" required>
                                <label for="type_bsn"> {{ __('BSN') }}</label>
                            </div>

                            <div>
                                <input type="radio" name="type" id="type_zorgnummer" value="zorgnummer">
                                <label for="type_zorgnummer">{{ __('COA healtcare number') }}</label>
                            </div>
                        </div>
                    </fieldset>

                    <div>
                        <input type="hidden" id="type"/>
                        <x-input-error for="type" id="type_error" />
                    </div>
                </fieldset>

                <fieldset id="personal-information-fieldset" class="hidden">
                    <legend>{{ __('Personal data') }}</legend>

                    <div class="bsn-field required" id="bsn-field">
                        <label for="bsn">{{ __('BSN') }}</label>
                        <div>
                            <x-required />{{-- Hidden by JS when not applicable --}}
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
                                aria-describedby="bsn_error"
                            />
                            <x-input-error for="bsn" id="bsn_error" />
                        </div>
                    </div>

                    <div class="coa-number-field required" id="zorgnummer-field">
                        <label for="zorgnummer">{{ __('COA healtcare number') }}</label>
                        <div>
                            <x-required />{{-- Hidden by JS when not applicable --}}
                            <input
                                id="zorgnummer"
                                name="zorgnummer"
                                type="text"
                                aria-describedby="zorgnummer_error"
                            />
                            <x-input-error for="zorgnummer" id="zorgnummer_error" />
                        </div>
                    </div>

                    <div class="no-opt-in-field bescas-field bsn-field coa-number-field required">
                        <label for="date_of_birth">{{ __('Year of birth') }}</label>
                        <div>
                            <x-required />{{-- Hidden by JS when not applicable --}}
                            <input
                                id="date_of_birth"
                                name="date_of_birth"
                                pattern="^(19|20)[0-9]{2}$"
                                title="{{ __('Year of Birth, between 1900 and current year. YYYY format.') }}"
                                aria-describedby="date_of_birth_error"
                            />
                            <x-input-error for="date_of_birth" id="date_of_birth_error" />
                        </div>
                    </div>

                    <div class="bsn-field coa-number-field required">
                        <label for="surname">{{ __('Birth name') }}</label>
                        <div>
                            <x-required />{{-- Hidden by JS when not applicable --}}
                            <input
                                id="surname"
                                name="surname"
                                type="text"
                                aria-describedby="surname_error"
                            />
                            <x-input-error for="surname" id="surname_error" />
                        </div>
                    </div>

                    <div class="no-opt-in-field bsn-field coa-number-field required">
                        <label for="location">{{  __('Current residence') }}</label>
                        <div>
                            <x-required />{{-- Hidden by JS when not applicable --}}
                            <input
                                id="location"
                                name="location"
                                type="text"
                                aria-describedby="location_error"
                            />
                            <x-input-error for="location" id="location_error" />
                        </div>
                    </div>

                    <div class="bescas-field">
                        <label for="location_bescas">{{  __('Location') }}</label>
                        <div>
                            <x-required />{{-- Hidden by JS when not applicable --}}
                            <select id="location_bescas" name="location_bescas" aria-describedby="location_bescas_error">
                                <option value=""></option>
                                <option value="AR">Aruba</option>
                                <option value="BO">Bonaire</option>
                                <option value="CU">Curaçao</option>
                                <option value="SA">Saba</option>
                                <option value="SE">St. Eustatius</option>
                                <option value="SM">St. Maarten</option>
                            </select>
                            <x-input-error for="location_bescas" id="location_bescas_error" />
                        </div>
                    </div>
                </fieldset>

                <fieldset id="vaccination-fieldset" class="hidden">
                    <legend>{{ __('Vaccination') }}</legend>

                    <div class="required">
                        <label for="date_of_vaccination" >{{ __('Date of vaccination') }}</label>
                        <div>
                            <x-required />{{-- Hidden by JS when not applicable --}}
                            <input
                                id="date_of_vaccination"
                                name="date_of_vaccination"
                                type="date"
                                pattern="^([0-9]{4})-([0-9]{2})-([0-9]{2})$"
                                aria-describedby="date_of_vaccination_error"
                            />
                            <x-input-error for="date_of_vaccination" id="date_of_vaccination_error" />
                        </div>
                    </div>

                    <div>
                        <label for="vaccine_name">{{  __('Vaccine name') }}</label>
                        <div>
                            <x-required />{{-- Hidden by JS when not applicable --}}
                            <select id="vaccine_name" name="vaccine_name" aria-describedby="vaccine_name_error">
                                @foreach ($vaccineProductNames as $vaccin)
                                    <option value="{{ $vaccin }}">{{ $vaccin }}</option>
                                    {{ $vaccin }}
                                @endforeach
                            </select>
                            <x-input-error for="vaccine_name" id="vaccine_name_error" />
                        </div>
                    </div>

                    <div class="required">
                        <label for="lot_number">{{  __('Lot number') }}</label>
                        <div>
                            <x-required />{{-- Hidden by JS when not applicable --}}
                            <input
                                id="lot_number"
                                name="lot_number"
                                type="text"
                                data-error-element-id="lot_number_error"
                                aria-describedby="lot_number_error lot_number_warning"
                            />
                            <x-input-error for="lot_number" id="lot_number_error" />
                            <x-input-warning for="lot_number" id="lot_number_warning" />
                        </div>
                    </div>

                    <fieldset id="repeat-vaccination-question-fieldset" class="grouped-choice-list">
                        <legend>{{ __('Repeat vaccination') }}</legend>
                        <div>
                            <div>
                                <input type="radio" name="repeat_vaccination" id="repeat-vaccination-yes" value="yes" required>
                                <label for="repeat-vaccination-yes">{{ __('Yes') }}</label>
                            </div>

                            <div>
                                <input type="radio" name="repeat_vaccination" id="repeat-vaccination-no" value="no">
                                <label for="repeat-vaccination-no">{{ __('No') }}, {{ __('vaccination is part of basic series') }}</label>
                            </div>

                            <div>
                                <input type="radio" name="repeat_vaccination" id="repeat-vaccination-unknown" value="unknown">
                                <label for="repeat-vaccination-unknown">{{ __('Unknown') }}</label>
                            </div>
                        </div>
                    </fieldset>

                    <fieldset id="vaccination-number-fieldset" class="grouped-choice-list hidden">
                        <legend for="vaccination_number">{{ __('Vaccination number') }}</legend>
                        <div>
                            @foreach(range(1, config('vaccination-numbers.available')) as $vaccinationNumber)
                                <x-vaccination-number-input :number="$vaccinationNumber" />
                            @endforeach
                            <x-vaccination-number-input :number="0" :text="__('Unknown')" />
                            <x-input-error for="vaccination_number" id="vaccination_number_error" />
                        </div>
                    </fieldset>

                    <fieldset id="booster-number-fieldset" class="grouped-choice-list hidden">
                        <legend for="vaccination_number">{{ __('Repeat vaccination number') }}</legend>
                        <div>
                            @foreach(range(1, config('vaccination-numbers.boosters_available')) as $vaccinationNumber)
                                <x-vaccination-number-input :number="$vaccinationNumber" number-prefix="BS" :text="__('repeat vaccination after basic series')" :append-number-in-label="true" />
                            @endforeach
                            <x-vaccination-number-input :number="0" :text="__('Unknown')" />
                            <x-input-error for="vaccination_number" id="vaccination_number_error" />
                        </div>
                    </fieldset>
                </fieldset>

                <fieldset id="applicator-fieldset" class="hidden">
                    <legend>{{ __('Applicator') }}</legend>
                    <div>
                        <label for="agb_code">{{ __('AGB') }}</label>
                        <div>
                            <input
                                id="agb_code"
                                name="agb_code"
                                maxlength="8"
                                type="number"
                                min="0"
                                aria-describedby="agb_code_error"
                            />
                            <x-input-error for="agb_code" id="agb_code_error" />
                        </div>
                    </div>

                    <div>
                        <input type="checkbox" id="allow_agb_code" name="allow_agb_code">
                        <label for="allow_agb_code">{{ __('Yes, enter this AGB code') }} {{ config('app.name') }}</label>
                    </div>
                </fieldset>

                <fieldset id="note-fieldset" class="hidden">
                    <legend>{{ __('Other') }}</legend>
                    <div>
                        <label for="note">{{ __('Note') }}</label>
                        <div>
                            <textarea id="note" name="note" aria-describedby="note_error"></textarea>
                            <x-input-error for="note" id="note_error" />
                        </div>
                    </div>
                </fieldset>

                <x-button type="submit" id="submitVaccination">{{ __('Register vaccination') }}</x-button>
            </form>
        </div>
    </section>
</x-app-layout>
