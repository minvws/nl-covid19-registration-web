<x-app-layout>
    <div class="flex-grow flex flex-col items-center px-4 pb-4 sm:pb-8">
        <div class="w-full sm:max-w-2xl">
            <div class="no-print" id="create">
                
                <div class="flex mb-4 justify-end">
                    <h1 class="flex-auto">
                        {{ __('Create medical dossier') }}
                    </h1>
                </div>

                <form
                    id="import-dossier"
                    name="import-dossier"
                    class="dossier"
                    method="POST" action="{{ route(config('routes.dossier').'.store') }}"
                    id="import-dossier" autocomplete="off">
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
                    @error('pubkey') <span class="text-ro-rood ">{{ $message }}</span>@enderror

                    <p class="text-right text-sm text-ro-grijs-7" aria-hidden>* {{ __('required fields') }}</p>
                    <div class="ro-content-panel mb-4">

                        <div class="ro-label">
                            <strong>{{ __('Personal data') }}</strong>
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

                        <div class="ro-form-field mt-4 ">
                            <x-label for="date_of_birth_sedula" >
                                {{ __('Date of birth') }}
                                <x-required class="text-ro-rood" />
                            </x-label>
                            <x-input
                                id="date_of_birth" name="date_of_birth"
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

                        <div class="flex items-center justify-end mt-4">
                            <span class="flex flex-grow w-full ro-error-panel inline p-4 hidden" id="name_status_text">
                                <span class="flex-2 icon mr-4"></span>
                                <p class="flex-grow text"></p>
                            </span>
                        </div>

                        <div class="mt-4">
                            <p class="text-sm font-semibold idPreviewLabel">
                                {{  __('Dutch ID name label') }}
                            </p>

                            <span id="result_prefix_surname" class="font-semibold"></span> <span id="result_surname" class="font-semibold"></span>
                        </div>

                        <div class="mt-4">
                            <p class="text-sm font-semibold idPreviewLabel">
                                {{  __('Dutch id first name label') }}
                            </p>

                            <span id="result_first_name"></span>
                        </div>

                        <div class="mt-4">
                            <p class="text-sm font-semibold idPreviewLabel">
                                {{  __('Location') }}
                            </p>

                            <span id="result_location"></span>
                            <input name="location" id="location" type="hidden" />
                        </div>

                        <div class="ro-form-field mt-4">
                            <input type="checkbox" id="checked_bsn" name="checked_bsn" class="mr-4">
                            <label for="checked_bsn">{{ __('Yes, I have checked above data') }}</label>
                            @error('checked_bsn')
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
                        <div class="flex items-center justify-end mt-4">
                            <x-button type="button" class="ml-4" id="requestData">
                                {{ __('Request name data') }}
                            </x-button>
                        </div>

                        <div class="ro-label mt-8">
                            <strong>{{ __('Health declaration') }}</strong>
                        </div>

                        <div class="ro-form-field mt-4">
                            <input type="checkbox" id="health_declaration" name="health_declaration" class="mr-4">
                            <label for="health_declaration">{{ __('Health declaration check') }}</label>
                            @error('health_declaration')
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
                            <x-label for="health_declaration_notes">
                            {{  __('Health declaration notes') }}
                            </x-label>
                            <textarea
                                id="health_declaration_notes" name="health_declaration_notes" class="to-textarea" autocomplete="off"></textarea>
                            @error('health_declaration_notes')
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

                        <div class="ro-label mt-8">
                            <strong>{{ __('Vaccination') }}</strong>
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
                            <div class="flex-2 pb-2">
                                <input type="checkbox" id="allow_agb_code" name="allow_agb_code" class="mr-4">
                                <label for="allow_agb_code">{{ __('Yes, enter this AGB code') }} {{ config('app.name') }}</label>
                            </div>
                        </div>

                        <div class="ro-form-field mt-4">
                            <div class="flex-2 pb-2">
                                <input type="checkbox" id="rivm_opt_in" name="rivm_opt_in" class="mr-4">
                                <label for="rivm_opt_in">{{ __('RIVM opt-in') }}</label>
                                @error('rivm_opt_in')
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
                        </div>

                        <div class="ro-form-field mt-4">
                            <div class="flex-2 pb-2">
                                <input type="checkbox" id="doctor_opt_in" name="doctor_opt_in" class="mr-4">
                                <label for="doctor_opt_in">{{ __('doctor opt-in') }}</label>
                                @error('doctor_opt_in')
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
                    </div>
                </form>
            </div>

            <div id="print" class="hidden">
                <div class="flex mb-4 justify-end">
                    <div class="flex-auto">
                        <h1 class="flex-auto">
                            {{ __('Medical dossier') }}
                        </h1>
                        <h1 id="confirm_dossier_id" class="text-ro-rood"></h1>
                    </div>

                    <div lcass="flex-1">
                        <canvas id="qr" class="ZKVIQrCode"></canvas>
                        <strong class="text-sm red">Let op deze Qr code bevat persoonlijke gegevens!</strong> <br />
                        <strong class="text-sm red">Dit document niet delen of fotograferen </strong>
                    </div>
                </div>
                <div class="text-sm">
                    
                    <div class="ro-label">
                        <strong>{{ __('Personal data') }}</strong>
                    </div>

                    <div class="flex">
                        <x-label class="flex-1">
                            {{ __('Date of birth') }}:
                        </x-label>

                        <div class="ro-label flex-1" id="confirm_date_of_birth"></div>
                    </div>

                    <div class="flex">
                        <x-label class="flex-1">
                            {{  __('First name') }}
                        </x-label>

                        <div class="ro-label flex-1" id="confirm_first_name"></div>
                    </div>

                    <div class="flex">
                        <x-label class="flex-1">
                            {{ __('Prefix surname') }}:
                        </x-label>
                        <div class="ro-label flex-1" id="confirm_prefix_surname"></div>
                    </div>

                    <div class="ro-form-field">
                        <x-label class="flex-1">
                            {{ __('Surname') }}:
                        </x-label>
                        <div class="ro-label flex-1" id="confirm_surname"></div>
                    </div>

                    <div class="ro-form-field">
                        <x-label class="flex-1">
                            {{ __('Location') }}:
                        </x-label>
                        <div class="ro-label flex-1" id="confirm_location"></div>
                    </div>

                    <div class="ro-form-field">
                        <x-label class="flex-1">
                            {{ __('RIVM opt-in') }}:
                        </x-label>
                        <div class="ro-label flex-1" id="confirm_rivm_opt_in"></div>
                    </div>

                    <div class="ro-form-field">
                        <x-label class="flex-1">
                            {{ __('doctor opt-in') }}:
                        </x-label>
                        <div class="ro-label flex-1" id="confirm_doctor_opt_in"></div>
                    </div>

                    <div class="ro-label mt-4">
                        <strong>{{ __('Health declaration') }}</strong>
                    </div>

                    <div class="ro-form-field">
                        <x-label class="flex-1">
                            {{ __('Health declaration') }}:
                        </x-label>
                        <div class="ro-label flex-1" id="confirm_health_declaration"></div>
                    </div>

                    <div class="ro-form-field">
                        <x-label class="flex-1">
                            {{ __('Health declaration notes') }}:
                        </x-label>
                        <div class="ro-label flex-1" id="confirm_health_declaration_notes"></div>
                    </div>

                    <div class="ro-label mt-4">
                        <strong>{{ __('Vaccination') }}</strong>
                    </div>
                    <div class="ro-form-field">
                        <x-label class="flex-1">
                            {{ __('Date of injection') }}:
                        </x-label>
                        <div class="ro-label flex-1" id="confirm_date_of_vaccination"></div>
                    </div>

                    <div class="ro-form-field">
                        <x-label class="flex-1">
                            {{ __('Agb code') }}:
                        </x-label>
                        <div class="ro-label flex-1" id="confirm_agb_code"></div>
                    </div>

                    <div class="ro-form-field">
                        <x-label class="flex-1">
                            {{  __('Vaccine name') }}:
                        </x-label>
                        <div class="ro-label flex-1" id="confirm_vaccine_name"></div>
                    </div>

                    <div class="ro-form-field">
                        <x-label class="flex-1">
                            {{ __('Lot number') }}:
                        </x-label>
                        <div class="ro-label flex-1" id="confirm_lot_number"></div>
                    </div>

                    <div class="ro-form-field">
                        <x-label class="flex-1">
                            {{ __('Selection criterion') }}:
                        </x-label>
                        <div class="ro-label flex-1" id="confirm_selection_criterion"></div>
                    </div>

                    <div class="ro-form-field">
                        <x-label class="flex-1">
                            {{ __('Vaccination') }}:
                        </x-label>
                        <div class="ro-label flex-1" id="confirm_vaccination_number"></div>
                    </div>

                    <x-button id="executePrint" class="no-print mt-4">
                        {{ __('Print') }}
                    </x-button>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
