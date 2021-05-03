<x-app-layout>
    <section id="create" class="form-view">
        <div>
            <h1>{{ __('Create medical dossier') }}</h1>

            <form
                id="import-dossier"
                name="import-dossier"
                class="dossier"
                method="POST"
                action="{{ route(config('routes.dossier').'.store') }}"
                autocomplete="off">
                @csrf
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
                @error('pubkey')
                    <p class="error">{{ $message }}</p>
                @enderror

                <p id="submitError" class="error hidden">
                    {{ __('The registration of the vaccination failed, please check the information in the form') }}
                </p>


                <fieldset>
                    <legend>{{ __('Personal data') }}</legend>

                    <div>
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
                            />
                            @error('bsn')
                                <p class="error">{{ $message }}</p>
                            @enderror
                            <p class="error hidden"></p>
                        </div>
                    </div>

                    <div>
                        <label for="date_of_birth">{{ __('Date of birth') }}</label>
                        <div>
                            <x-required />
                            <input
                                id="date_of_birth"
                                name="date_of_birth"
                                type="date"
                                pattern="^([0-9]{4})-([0-9]{2})-([0-9]{2})$"
                                required
                            />
                            @error('date_of_birth')
                                <p class="error">{{ $message }}</p>
                            @enderror
                            <p class="error hidden"></p>
                        </div>
                    </div>

                    <x-button type="button" id="requestData">
                        {{ __('Request name data') }}
                    </x-button>

                    {{-- Content provided via JavaScript --}}
                    <p class="error hidden" id="name_status_text"></p>

                    <div id="id_card_preview" class="hidden">
                        <label>{{ __('ID/passport check') }}</label>
                        <dl>
                            <dd>{{  __('Dutch ID name label') }}</dd>
                            <dt>
                                {{-- Content provided via JavaScript --}}
                                <strong id="result_prefix_surname"></strong>
                                <strong id="result_surname"></strong>
                                <input name="surname" id="surname" type="hidden" />
                            </dt>
                            <dd>{{  __('Dutch id first name label') }}</dd>
                            {{-- Content provided via JavaScript --}}
                            <dt id="result_first_name"></dt>
                            <dd>{{  __('Dutch ID location label') }}</dd>
                            {{-- Content provided via JavaScript --}}
                            <dt id="result_location"></dt>
                            <input name="location" id="location" type="hidden" />
                        </dl>
                    </div>

                    <div id="previous_dossiers" class="hidden">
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

                    <div>
                        <x-required />
                        <input type="checkbox" id="checked_bsn" name="checked_bsn">
                        <label for="checked_bsn">{{ __('Yes, I have checked above data') }}</label>
                        @error('checked_bsn')
                            <p class="error">{{ $message }}</p>
                        @enderror
                        <p class="error hidden"></p>
                    </div>

                </fieldset>

                <fieldset>
                    <legend>{{ __('Health declaration') }}</legend>

                    <div>
                        <x-required />
                        <input type="checkbox" id="health_declaration" name="health_declaration">
                        <label for="health_declaration">{{ __('Health declaration check') }}</label>
                        @error('health_declaration')
                            <p class="error">{{ $message }}</p>
                        @enderror
                        <p class="error hidden"></p>
                    </div>

                    <div>
                        <label for="health_declaration_notes">{{  __('Health declaration notes') }}</label>
                        <textarea
                            id="health_declaration_notes"
                            name="health_declaration_notes"
                        ></textarea>
                        @error('health_declaration_notes')
                            <p class="error">{{ $message }}</p>
                        @enderror
                        <p class="error hidden"></p>
                    </div>

                    <div>
                        <input type="checkbox" id="rivm_opt_in" name="rivm_opt_in">
                        <label for="rivm_opt_in">{{ __('RIVM opt-in') }}</label>
                        @error('rivm_opt_in')
                        <p class="error">{{ $message }}</p>
                        @enderror
                        <p class="error hidden"></p>
                    </div>

                    <div>
                        <input type="checkbox" id="doctor_opt_in" name="doctor_opt_in">
                        <label for="doctor_opt_in">{{ __('doctor opt-in') }}</label>
                        @error('doctor_opt_in')
                            <p class="error">{{ $message }}</p>
                        @enderror
                        <p class="error hidden"></p>
                    </div>
                </fieldset>

                <fieldset>
                    <legend>{{ __('Vaccination') }}</legend>

                    <div>
                        <label for="date_of_vaccination" >{{ __('Date of injection') }}</label>
                        <div>
                            <x-required />
                            <input
                                id="date_of_vaccination"
                                name="date_of_vaccination"
                                type="date"
                                pattern="^([0-9]{4})-([0-9]{2})-([0-9]{2})$"
                            />
                            @error('date_of_vaccination')
                                <p class="error">{{ $message }}</p>
                            @enderror
                            <p class="error hidden"></p>
                        </div>
                    </div>

                    <div>
                        <label for="agb_code">{{ __('AGB') }}</label>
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

                    <div>
                        <label for="selection_criterion">{{ __('Selection criterion') }}</label>
                        <div>
                            <x-required />
                            <select id="selection_criterion" name="selection_criterion" required>
                                <option value=""></option>
                                <option value="1">{{ __('Medisch') }}</option>
                                <option value="2">{{ __('Beroeps') }}</option>
                                <option value="3" selected="selected">{{ __('Leeftijd') }}</option>
                            </select>
                            @error('selection_criterion')
                                <p class="error">{{ $message }}</p>
                            @enderror
                            <p class="error hidden"></p>
                        </div>
                    </div>

                    <div>
                        <label for="vaccination_number">{{ __('Vaccination') }}</label>
                        <div>
                            <x-required />
                            <select id="vaccination_number" name="vaccination_number" required>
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
                        <input type="checkbox" id="allow_agb_code" name="allow_agb_code">
                        <label for="allow_agb_code">{{ __('Yes, enter this AGB code') }} {{ config('app.name') }}</label>
                    </div>
                </fieldset>

                <x-button type="submit">{{ __('Register') }}</x-button>
            </form>
        </div>
    </section>

    <article id="print" class="hidden print">
        <div class="print:pt-0 print:pb-0">
            <div class="flex items-center">
                <div>
                    <h1>
                        {{ __('Medical dossier') }}
                        <strong id="confirm_dossier_id" class="text-ro-rood"></strong>
                    </h1>
                    <p class="warning my-4">
                        {{ __('This QR code contains personal information! Do not share or photograph this document.') }}
                    </p>
                </div>
                <canvas
                    id="qr"
                    role="img"
                    aria-label="{{ __('QR code') }}"
                    class="">
                </canvas>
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
                            <td>{{ __('Date of injection') }}</td>
                            <td id="confirm_date_of_vaccination"></td>
                        </tr>

                        <tr>
                            <td>{{ __('Agb code') }}</td>
                            <td id="confirm_agb_code"></td>
                        </tr>

                        <tr>
                            <td>{{ __('Selection criterion') }}</td>
                            <td id="confirm_selection_criterion"></td>
                        </tr>

                        <tr>
                            <td>{{ __('Vaccination') }}</td>
                            <td id="confirm_vaccination_number"></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <x-button id="executePrint" class="mt-4 no-print">
                {{ __('Print') }}
            </x-button>
        </div>
    </article>
</x-app-layout>
