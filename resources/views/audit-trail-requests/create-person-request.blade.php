<x-app-layout>
    <section class="form-view">
        <div>
            <h1>{{ __('Request personal logdata') }}</h1>
            <form
                id="audit_trail_person"
                class="horizontal-view"
                name="audit_trail_person"
                method="POST" action="{{ route('audit-trail-request.store-person-request') }}"
                autocomplete="off">
                @csrf
                <input type="hidden" name="type" id="type" value="audit_trail_person">
                <input type="hidden" name="pubkey" id="pubkey" value="{{ config('crypto.pubkey_client') }}">
                <input type="hidden" name="vaccinationBatches" id="vaccinationBatches" value="[]">
                <input type="hidden" name="vaccineProductNames" id="vaccineProductNames" value="[]">

                <p class="error hidden" id="submitError">
                {{ __('Could not file your request. Please check the error messages below.') }}
                </p>

                <fieldset>
                    <legend>{{ __('Request personal logdata') }}</legend>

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
                            <x-input-error for="bsn" id="bsn_error" />
                        </div>
                    </div>
                    <div class="required">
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
                    <div class="required">
                        <label for="date_of_birth" >{{ __('Date of birth') }}</label>
                        <div>
                            <x-required />
                            <input
                                required
                                id="date_of_birth"
                                name="date_of_birth"
                                type="date"
                                pattern="^([0-9]{4})-([0-9]{2})-([0-9]{2})$"
                                aria-describedby="date_of_birth_error"
                            />
                            <x-input-error for="date_of_birth" id="date_of_birth_error" />
                        </div>
                    </div>
                    <div>
                        <label for="start_date" >{{ __('Start date') }}</label>
                        <div>
                            <input
                                id="start_date"
                                name="start_date"
                                type="date"
                                pattern="^([0-9]{4})-([0-9]{2})-([0-9]{2})$"
                                aria-describedby="start_date_error"
                            />
                            <x-input-error for="start_date" id="start_date_error" />
                        </div>
                    </div>

                    <div>
                        <label for="end_date" >{{ __('End date') }}</label>
                        <div>
                            <input
                                id="end_date"
                                name="end_date"
                                type="date"
                                pattern="^([0-9]{4})-([0-9]{2})-([0-9]{2})$"
                                aria-describedby="end_date_error"
                            />
                            <x-input-error for="end_date" id="end_date_error" />
                        </div>
                    </div>

                </fieldset>
                <x-button type="submit">{{ __('File a request') }}</x-button>
            </form>
        </div>
    </section>
</x-app-layout>