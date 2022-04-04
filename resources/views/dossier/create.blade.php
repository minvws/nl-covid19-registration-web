<x-app-layout>
    <section id="create" class="form-view">
        <div>
            <h1>{{ __('Create medical dossier') }}</h1>

            <a id="import-link" href="{{ route(config('routes.dossier').'.import') }}" class="ro-tekst-button">
                {{ __('Import CSV') }}
            </a>

            <form
                class="horizontal-view help"
                id="import-dossier"
                name="import-dossier"
                method="POST"
                action="{{ route(config('routes.dossier').'.store') }}"
                autocomplete="off">
                <input type="hidden" name="pubkey" id="pubkey" value="{{ config('crypto.pubkey_client') }}">
                <input type="hidden" name="zkviPubKey" id="zkviPubkey" value="{{ config('crypto.zkvi_pubkey_client') }}">
                <input type="hidden" name="type" id="type" value="dossier">
                <input type="hidden" name="validate_agb_code_route" value="{{ route(config('routes.vaccinations').'.validate') }}">
                <input type="hidden" name="js_detected" id="js_detected" value="0">
                <input type="hidden" name="source" id="source" value="web">
                <input type="hidden" name="row_number" id="row_number" value="">
                <input type="hidden" name="filename" id="filename" value="">
                <input type="hidden" name="vaccinationBatches" id="vaccinationBatches" value="{{ $vaccinationBatches->toJson() }}">
                <input type="hidden" name="vaccineProductNames" id="vaccineProductNames" value="{{ $vaccineProductNames->toJson() }}">
                <input type="hidden" name="date_of_vaccination_max_days_old" id="date_of_vaccination_max_days_old" value="{{ env('ZKVI_DATE_OF_VACCINATION_MAX_DAYS_OLD', App\Models\Vaccination::ZKVI_DATE_OF_VACCINATION_MAX_DAYS_OLD) }}">
                <input type="hidden" name="bsn_external" id="bsn_external" value="">
                @error('pubkey')<p class="error">{{ $message }}</p>@enderror

                <p id="submitError" class="error hidden" role="alert" aria-label="{{__('error') }}">
                    <span>{{__('Error') }}:</span>
                    {{ __('The registration of the vaccination failed, please check the information in the form') }}
                </p>

                <fieldset>
                    <legend>{{ __('Personal data') }}</legend>

                    <div class="required">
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
                                required
                                aria-describedby="bsn_error"
                            />
                            <x-collapsed-explanation label="{{ __('BSN') }}">
                                {{ __('Fill in the personal number that is listed on the identification. On new Dutch passports and ID cards, the BSN can be found on the back.') }}
                            </x-collapsed-explanation>
                            <x-input-error for="bsn" id="bsn_error" />
                        </div>
                    </div>

                    <div class="required">
                        <label for="date_of_birth">{{ __('Date of birth') }}</label>
                        <div>
                            <x-required />
                            <input
                                id="date_of_birth"
                                name="date_of_birth"
                                type="date"
                                pattern="^([0-9]{4})-([0-9]{2})-([0-9]{2})$"
                                required
                                aria-describedby="date_of_birth_error"
                            />
                            <x-input-error for="date_of_birth" id="date_of_birth_error" />
                        </div>
                    </div>

                    <x-button type="button" id="requestData">
                        {{ __('Request name data') }}
                    </x-button>

                    {{-- Content provided via JavaScript --}}
                    <p class="error hidden" role="group" aria-label="{{__('error') }}" id="bsn_lookup_status_text"></p>

                    {{-- Content provided via JavaScript --}}
                    <p class="warning hidden" role="group" aria-label="{{__('warning') }}" id="manual_input_required_text"></p>

                    {{-- Content provided via JavaScript --}}
                    <p class="explanation hidden" role="group" aria-label="{{__('explanation') }}" id="incomplete_record_text"></p>

                    <div class="hidden manual-input required">
                        <label for="first_name">{{ __('First name') }}</label>
                        <div>
                            <x-required />
                            <input
                                id="first_name"
                                name="first_name"
                                type="text"
                                required
                                aria-describedby="first_name_error"
                            />
                            <x-input-error for="first_name" id="first_name_error" />
                        </div>
                    </div>

                    <div class="hidden manual-input">
                        <label for="prefix_surname">{{ __('Prefix surname') }}</label>
                        <div>
                            <input
                                id="prefix_surname"
                                name="prefix_surname"
                                type="text"
                                aria-describedby="prefix_surname_error"
                            />
                            <x-input-error for="prefix_surname" id="prefix_surname_error" />
                        </div>
                    </div>


                    <div class="hidden manual-input required">
                        <label for="surname">{{ __('Surname') }}</label>
                        <div>
                            <x-required />
                            <input
                                id="surname"
                                name="surname"
                                type="text"
                                required
                                aria-describedby="surname_error"
                            />
                            <x-input-error for="surname" id="surname_error" />
                        </div>
                    </div>

                    <div class="hidden manual-input required">
                        <label for="manual-location">{{  __('Location') }}</label>
                        <div>
                            <x-required />
                            <input
                                id="location"
                                name="location"
                                type="text"
                                required
                                aria-describedby="location_error"
                            />
                            <x-input-error for="location" id="location_error" />
                        </div>
                    </div>

                    <div id="id_card_preview" class="hidden" aria-live="polite" aria-describedby="id_card_preview_label">
                        <label id="id_card_preview_label">
                            {{ __('Identification check') }}
                        </label>
                        <dl>
                            <dd>{{  __('Dutch ID name label') }}</dd>
                            <dt>
                                {{-- Content provided via JavaScript --}}
                                <strong id="result_prefix_surname"></strong>
                                <strong id="result_surname"></strong>
                            </dt>
                            <dd>{{  __('Dutch id first name label') }}</dd>
                            {{-- Content provided via JavaScript --}}
                            <dt id="result_first_name"></dt>
                            <dd>{{  __('Dutch ID location label') }}</dd>
                            {{-- Content provided via JavaScript --}}
                            <dt id="result_location"></dt>
                        </dl>
                    </div>

                    <div id="previous_dossiers" class="hidden" aria-live="polite">
                        <label>{{  __('Previous Dossiers') }}</label>
                        <div id="result_dossiers"></div>
                        <template id="result_dossiers_template">
                            <div class="result_dossier_entry">
                                <p><span>{{ __('First vaccination date') }}:</span> <span class="first_vaccination_text"></span></p>
                                <p><span>{{ __('Second vaccination date') }}:</span> <span class="second_vaccination_text"></span></p>
                                <p><span>{{ __('Lot number') }}:</span> <span class="lot_number_text"></span></p>
                                <p><span>{{ __('Vaccine name') }}:</span> <span class="vaccine_name_text"></span></p>
                                <p><span>{{ __('Health declaration notes') }}:</span> <span class="notes_text"></span></p>
                            </div>
                        </template>
                    </div>

                    <div class="required">
                        <x-required />
                        <input
                            type="checkbox"
                            id="checked_bsn"
                            name="checked_bsn"
                            aria-describedby="checked_bsn_error"
                        >
                        <label for="checked_bsn">{{ __('Yes, I have checked above data') }}</label>
                        <x-collapsed-explanation label="{{ __('Yes, I have checked above data') }}">
                            {{ __('Check whether these details match those on the identification. This helps ensure the correct details are registered.') }}
                        </x-collapsed-explanation>
                        <x-input-error for="checked_bsn" id="checked_bsn_error" />
                    </div>

                </fieldset>

                <fieldset>
                    <legend>{{ __('Health declaration') }}</legend>

                    <div class="required">
                        <x-required />
                        <input
                            type="checkbox"
                            id="health_declaration"
                            name="health_declaration"
                            aria-describedby="health_declaration_error"
                        >
                        <label for="health_declaration">{{ __('Health declaration check') }}</label>
                        <x-collapsed-explanation label="{{ __('Health declaration check') }}">
                            {{ __('Verify whether the health declaration is filled out correctly and this person cleared to be vaccinated.') }}
                        </x-collapsed-explanation>
                        <x-input-error for="health_declaration" id="health_declaration_error" />
                    </div>

                    <div>
                        <label for="health_declaration_notes">{{  __('Health declaration notes') }}</label>
                        <textarea
                            id="health_declaration_notes"
                            name="health_declaration_notes"
                        ></textarea>
                        <x-input-error for="health_declaration_notes" />
                    </div>

                    <div>
                        <input type="checkbox" id="rivm_opt_in" name="rivm_opt_in" aria-describedby="rivm_opt_in_error">
                        <label for="rivm_opt_in">{{ __('RIVM opt-in') }}</label>
                        <x-collapsed-explanation label="{{ __('RIVM opt-in') }}">
                            {{ __('Ask the client permission to share personal and medical information with the RIVM. This will be used for research into the vaccination campaign.') }}
                        </x-collapsed-explanation>
                        <x-input-error for="rivm_opt_in" id="rivm_opt_in_error" />
                    </div>

                    <div>
                        <input type="checkbox" id="doctor_opt_in" name="doctor_opt_in" aria-describedby="doctor_opt_in_error">
                        <label for="doctor_opt_in">{{ __('doctor opt-in') }}</label>
                        <x-collapsed-explanation label="{{ __('doctor opt-in') }}">
                            {{ __('Ask the client permission to share personal and medical information with the general practitioner.') }}
                        </x-collapsed-explanation>
                        <x-input-error for="doctor_opt_in" id="doctor_opt_in_error" />
                    </div>
                </fieldset>

                <fieldset>
                    <legend>{{ __('Vaccination') }}</legend>

                    <div class="required">
                        <label for="date_of_vaccination" >{{ __('Date of vaccination') }}</label>
                        <div>
                            <x-required />
                            <input
                                id="date_of_vaccination"
                                name="date_of_vaccination"
                                type="text"
                                aria-describedby="date_of_vaccination_error"
                            />
                            <x-input-error for="date_of_vaccination" id="date_of_vaccination_error" />
                            <p class="warning hidden" id="date_of_vaccination_warning">
                            </p>
                        </div>
                    </div>

                    @if($user->organisation && $user->organisation->agb_code)
                    <input type="hidden" id="agb_code" name="agb_code" value="{{ $user->organisation->agb_code }}">
                    <x-input-error for="agb_code" id="agb_code_error" />
                    @else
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
                    @endif

                    <div>
                        <label for="responsible_physician">{{ __('AGB code responsible physician') }}</label>
                        <div>
                            <input
                                id="responsible_physician"
                                name="responsible_physician"
                                maxlength="8"
                                type="number"
                                min="0"
                                aria-describedby="responsible_physician_error"
                                />
                            <x-input-error for="responsible_physician" id="responsible_physician_error" />
                        </div>
                    </div>

                    <fieldset class="grouped-choice-list">
                        <legend for="selection_criterion">{{ __('Selection criterion') }}</legend>
                        <div>
                            <div>
                                <input
                                    type="radio"
                                    id="selection_criterion_0"
                                    name="selection_criterion"
                                    aria-describedby="selection_criterion_error"
                                    value="">
                                <label for="selection_criterion_0">{{ __('Nonspecified') }}</label>
                            </div>

                            <div>
                                <input
                                    type="radio"
                                    id="selection_criterion_1"
                                    name="selection_criterion"
                                    aria-describedby="selection_criterion_error"
                                    value="1">
                                <label for="selection_criterion_1">{{ __('Medical') }}</label>
                            </div>
                            <div>
                                <input
                                    type="radio"
                                    id="selection_criterion_2"
                                    name="selection_criterion"
                                    aria-describedby="selection_criterion_error"
                                    value="2"
                                    checked>
                                <label for="selection_criterion_2">{{ __('Occupational') }}</label>
                            </div>
                            <div>
                                <input
                                    type="radio"
                                    id="selection_criterion_3"
                                    name="selection_criterion"
                                    aria-describedby="selection_criterion_error"
                                    value="3">
                                <label for="selection_criterion_3">{{ __('Age') }}</label>
                            </div>
                            <x-input-error for="selection_criterion" id="selection_criterion_error" />
                        </div>
                    </fieldset>

                    <fieldset class="required grouped-choice-list">
                        <legend for="vaccination_number">{{ __('Vaccination') }}</legend>
                        <div>
                            <x-required />
                            <div>
                                <input
                                    type="radio"
                                    id="vaccination_number_1"
                                    name="vaccination_number"
                                    aria-describedby="vaccination_number_error"
                                    value="1">
                                <label for="vaccination_number_1">{{ __('First') }} {{ __('Vaccination') }}</label>
                            </div>
                            <div>
                                <input
                                    type="radio"
                                    id="vaccination_number_2"
                                    name="vaccination_number"
                                    aria-describedby="vaccination_number_error"
                                    value="2">
                                <label for="vaccination_number_2">{{ __('Second') }} {{ __('Vaccination') }}</label>
                            </div>
                            <div>
                                <input
                                    type="radio"
                                    id="vaccination_number_3"
                                    name="vaccination_number"
                                    aria-describedby="vaccination_number_error"
                                    value="3">
                                <label for="vaccination_number_3">{{ __('Third') }} {{ __('Vaccination') }}</label>
                            </div>
                            <div>
                                <input
                                    type="radio"
                                    id="vaccination_number_4"
                                    name="vaccination_number"
                                    aria-describedby="vaccination_number_error"
                                    value="4">
                                <label for="vaccination_number_4">{{ __('Fourth') }} {{ __('Vaccination') }}</label>
                            </div>
                            <div>
                                <input
                                    type="radio"
                                    id="vaccination_number_BS01"
                                    name="vaccination_number"
                                    aria-describedby="vaccination_number_error"
                                    value="BS01">
                                <label for="vaccination_number_BS01">{{ __('First Booster') }}</label>
                            </div>
                            <div>
                                <input
                                    type="radio"
                                    id="vaccination_number_BS02"
                                    name="vaccination_number"
                                    aria-describedby="vaccination_number_error"
                                    value="BS02">
                                <label for="vaccination_number_BS02">{{ __('Second Booster') }}</label>
                            </div>
                            <div>
                                <input
                                    type="radio"
                                    id="vaccination_number_unknown"
                                    name="vaccination_number"
                                    aria-describedby="vaccination_number_error"
                                    value="0"
                                    checked>
                                <label for="vaccination_number_unknown">{{ __('Unknown') }}</label>
                            </div>
                            <x-input-error for="vaccination_number" id="vaccination_number_error" />
                        </div>
                    </fieldset>

                    @if($user->organisation && $user->organisation->agb_code)
                        <input type="hidden" id="allow_agb_code" name="allow_agb_code" value="on">
                    @else
                        <div>
                            <input type="checkbox" id="allow_agb_code" name="allow_agb_code">
                            <label for="allow_agb_code">{{ __('Yes, enter this AGB code') }} {{ config('app.name') }}</label>
                        </div>
                    @endif
                </fieldset>

                <x-button type="submit" id="submitDossier">{{ __('Register') }}</x-button>
            </form>
        </div>
    </section>

    <article id="print" class="hidden print">
        <div>
            <div class="dossier-header">
                <div id="qr-wrapper">
                    <canvas id="qr" role="img" aria-label="{{ __('QR code') }}"></canvas>
                </div>
                <div>
                    <h1>
                        {{ __('Medical dossier') }}
                        <strong id="confirm_dossier_id"></strong>
                    </h1>
                    <p class="warning">
                        {{ __('This QR code contains personal information! Do not share or photograph this document.') }}
                    </p>
                </div>
            </div>

            <div class="horizontal-scroll">
                <table>
                    <tbody>
                        <tr>
                            <th colspan="2">{{ __('Personal data') }}</th>
                        </tr>
                        <tr>
                            <td width="50%">{{ __('Date of birth') }}</td>
                            <td id="confirm_date_of_birth"></td>
                        </tr>
                        <tr>
                            <td>{{  __('First name') }}</td>
                            <td id="confirm_first_name"></td>
                        </tr>
                        <tr>
                            <td>{{ __('Prefix surname') }}</td>
                            <td id="confirm_prefix_surname"></td>
                        </tr>
                        <tr>
                            <td> {{ __('Surname') }}</td>
                            <td id="confirm_surname"></td>
                        </tr>
                        <tr>
                            <td>{{ __('Location') }}</td>
                            <td id="confirm_location"></td>
                        </tr>
                        <tr>
                            <td>{{ __('RIVM opt-in') }}</td>
                            <td id="confirm_rivm_opt_in"></td>
                        </tr>
                        <tr>
                            <td>{{ __('doctor opt-in') }}</td>
                            <td id="confirm_doctor_opt_in"></td>
                        </tr>
                    </tbody>
                    <tbody>
                        <tr>
                            <th colspan="2">{{ __('Health declaration') }}</th>
                        </tr>
                        <tr>
                            <td>{{ __('Health declaration') }}</td>
                            <td id="confirm_health_declaration"></td>
                        </tr>
                        <tr>
                            <td>{{ __('Health declaration notes') }}</td>
                            <td id="confirm_health_declaration_notes"></td>
                        </tr>
                    </tbody>
                    <tbody>
                        <tr>
                            <th colspan="2">{{ __('Vaccination') }}</th>
                        </tr>
                        <tr>
                            <td>{{ __('Date of vaccination') }}</td>
                            <td id="confirm_date_of_vaccination"></td>
                        </tr>

                        <tr>
                            <td>{{ __('AGB') }}</td>
                            <td id="confirm_agb_code"></td>
                        </tr>

                        <tr>
                            <td>{{ __('AGB code responsible physician') }}</td>
                            <td id="confirm_responsible_physician"></td>
                        </tr>

                        <tr>
                            <td>{{ __('Selection criterion') }}</td>
                            <td id="confirm_selection_criterion"></td>
                        </tr>

                        <tr>
                            <td>{{ __('Booster') }}</td>
                            <td id="confirm_vaccination_booster"></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <x-button id="executePrint" class="secondary">
                {{ __('Print') }}
            </x-button>
            <a href="{{ route(config('routes.dossier').'.create') }}" class="button">
                {{ __('Next dossier') }}
            </a>
        </div>
    </article>
</x-app-layout>
