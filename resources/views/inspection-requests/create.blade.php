<x-app-layout>
    <section class="form-view">
        <div>
            <h1>{{ __('File an inspection request') }}</h1>
            <form
                class="bsn"
                name="inspection_request"
                method="POST" action="{{ route(config('routes.inspection-requests').'.store') }}"
                id="inspection_request" autocomplete="off"
            >
                @csrf
                <input type="hidden" name="type" id="type" value="inspection_request">
                <input type="hidden" name="pubkey" id="pubkey" value="{{ config('crypto.pubkey_client') }}">
                <input type="hidden" name="vaccinationBatches" id="vaccinationBatches" value="{{ $vaccinationBatches->toJson() }}">
                <input type="hidden" name="vaccineProductNames" id="vaccineProductNames" value="{{ $vaccineProductNames->toJson() }}">

                <p class="error hidden" id="submitError">
                {{ __('Could not file your request. Please check the error messages below.') }}
                </p>

                <fieldset>
                    <legend>{{ __('Search by') }}</legend>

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
                            />
                            <x-input-error for="bsn" id="bsn_error" />
                        </div>
                    </div>

                    <div class="required">
                        <label for="date_of_birth">{{ __('Year of birth') }}</label>
                        <div>
                            <x-required />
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

                    <div class="required">
                        <label for="vaccine_name">{{  __('Vaccine name') }}</label>
                        <div>
                            <x-required />
                            <select
                                id="vaccine_name"
                                name="vaccine_name"
                                aria-describedby="vaccine_name_error"
                            >
                                <option />
                                @foreach ($vaccineProductNames as $vaccin)
                                    <option value="{{ $vaccin }}">{{ $vaccin }}</option>
                                    {{ $vaccin }}
                                @endforeach
                            </select>
                            <x-input-error for="vaccine_name" id="vaccine_name_error" />
                        </div>
                    </div>

                    <div class="required">
                        <label for="vaccine_name">{{  __('Lot number') }}</label>
                        <div>
                            <x-required />
                            <select
                                id="lot_number"
                                name="lot_number"
                                aria-describedby="lot_number_error"
                            >
                                <option />
                                @foreach ($vaccinationBatches as $batch)
                                    <option value="{{ $batch->lot_number }}">{{ $batch->lot_number }}</option>
                                    {{ $batch->lot_number }}
                                @endforeach
                            </select>
                            <x-input-error for="lot_number" id="lot_number_error" />
                        </div>
                    </div>

                <div class="required">
                    <label for="reason">{{ __('Reason for inspection request') }}</label>
                    <div>
                        <x-required />
                        <textarea id="reason" name="reason" aria-describedby="reason_error"></textarea>
                        <x-input-error for="reason" id="reason_error" />
                    </div>
                </fieldset>

                <x-button type="submit">{{ __('File a request') }}</x-button>
            </form>
        </div>
    </section>
</x-app-layout>