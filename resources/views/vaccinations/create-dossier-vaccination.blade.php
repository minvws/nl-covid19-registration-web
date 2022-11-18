<x-app-layout>
    <section class="form-view">
        <div>
            <h1>{{ __('Register vaccination') }}</h1>

            <form
                class="dossier horizontal-view"
                id="import-dossier-vaccination"
                name="import-dossier-vaccination"
                method="POST"
                action="{{ route('vaccinations.dossier.store') }}"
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
                <input type="hidden" name="type" value="dossier_vaccination">
                <input type="hidden" name="date_of_vaccination_max_days_old" id="date_of_vaccination_max_days_old" value="{{ env('ZKVI_DATE_OF_VACCINATION_MAX_DAYS_OLD', App\Models\Vaccination::ZKVI_DATE_OF_VACCINATION_MAX_DAYS_OLD) }}">
                @error('pubkey') <p class="error">{{ $message }}</p>@enderror

                <input type="hidden" id="dossier_id" name="dossier_id" required />
                <x-input-error for="dossier_id" id="dossier_id_error" />

                <p class="error hidden" id="submitError" role="alert">
                    {{ __('The registration of the vaccination failed, please check the information in the form') }}
                </p>


                <fieldset>
                    <legend>{{ __('Dossier') }}</legend>
                    <div id="qr_scan">
                        <label for="qr_code_or_dossier_id">{{ __('QR scan or dossier ID') }}</label>
                        <div>
                            <x-required />
                            <textarea
                                id="qr_code_or_dossier_id"
                                name="qr_code_or_dossier_id"
                                required
                                aria-describedby="qr_code_or_dossier_id_error"></textarea>
                            <x-input-error for="qr_code_or_dossier_id" id="qr_code_or_dossier_id_error" />
                        </div>
                    </div>

                    <p id="qr_scan_success" class="confirmation hidden"></p>

                    <dl id="qr_confirm" class="hidden">
                        <div>
                            <dt>{{  __('Dossier ID') }}</dt>
                            <dd id="confirm_dossier_id"></dd>
                        </div>
                        <div>
                            <dt>{{  __('Name') }}</dt>
                            <dd id="confirm_name"></dd>
                        </div>
                    </dl>
                </fieldset>

                <fieldset>
                    <legend>{{ __('Vaccination') }}</legend>
                    <div>
                        <label for="vaccine_name">{{  __('Vaccine name') }}</label>
                        <div>
                            <x-required />
                            <select id="vaccine_name" name="vaccine_name" required aria-describedby="vaccine_name_error">
                                @foreach ($vaccineProductNames as $vaccin)
                                    <option value="{{ $vaccin }}">{{ $vaccin }}</option>
                                    {{ $vaccin }}
                                @endforeach
                            </select>
                            <x-input-error for="vaccine_name" id="vaccine_name_error" />
                        </div>
                    </div>

                    <div>
                        <label for="lot_number">{{  __('Lot number') }}</label>
                        <div>
                            <x-required />
                            <input
                                id="lot_number"
                                name="lot_number"
                                type="text"
                                required
                                aria-describedby="lot_number_error lot_number_warning"
                            />
                            <x-input-error for="lot_number" id="lot_number_error" />
                            <x-input-warning for="lot_number" id="lot_number_warning" />
                        </div>
                    </div>


                    <div>
                        <label for="date_of_vaccination" >{{ __('Date of vaccination') }}</label>
                        <div>
                            <x-required />
                            <input
                                id="date_of_vaccination"
                                name="date_of_vaccination"
                                type="text"
                                required
                                aria-describedby="date_of_vaccination_error date_of_vaccination_warning"
                            />
                            <x-input-error for="date_of_vaccination" id="date_of_vaccination_error" />
                            <x-input-warning for="date_of_vaccination" id="date_of_vaccination_warning" />
                        </div>
                    </div>
                </fieldset>

                <x-button type="submit" id="submitVaccination">{{ __('Register') }}</x-button>
            </form>
        </div>
    </section>
</x-app-layout>
