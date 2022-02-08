<x-app-layout>
    <section class="form-view">
        <div>
            <h1>{{ __('Request registrant logdata') }}</h1>
            <form
                id="audit_trail_registrant"
                class="horizontal-view"
                name="audit_trail_registrant"
                method="POST" action="{{ route('audit-trail-request.store-registrant-request') }}"
                autocomplete="off">
                @csrf
                <input type="hidden" name="type" id="type" value="audit_trail_registrant">
                <input type="hidden" name="pubkey" id="pubkey" value="{{ config('crypto.pubkey_client') }}">
                <input type="hidden" name="vaccinationBatches" id="vaccinationBatches" value="[]">
                <input type="hidden" name="vaccineProductNames" id="vaccineProductNames" value="[]">
                <input type="hidden" name="vaccineProductNames" id="vaccineProductNames" value="[]">

                <p class="error hidden" id="submitError">
                    {{ __('Could not file your request. Please check the error messages below.') }}
                </p>

                <fieldset>
                    <legend>{{ __('Request registrant logdata') }}</legend>

                    <div>
                        <label for="registrant">{{  __('Registrant') }}</label>
                        <div>
                            <select id="registrant" name="registrant" aria-describedby="registrant_error">
                                <option/>
                                @foreach ($user->createdUsers as $registrant)
                                    <option value="{{ $registrant->email }}">{{ $registrant->name }}</option>
                                    {{ $registrant->name }}
                                @endforeach
                                <option value="{{ $user->email }}">{{ $user->name }}</option>
                            </select>
                            <x-input-error for="registrant" id="registrant_error"/>
                        </div>
                    </div>

                    <div>
                        <label for="role">{{  __('Request as') }}</label>
                        <div>
                            <select id="role" name="role" aria-describedby="role_error">
                                <option value="05">05 - Zorgprofessional</option>
                                <option value="06">06 - Indirecte zorgprofessional</option>
                                <option value="07">07 - Ondersteunde zorgpartij</option>
                            </select>
                            <x-input-error for="registrant" id="registrant_error"/>
                        </div>
                    </div>

                    <div>
                        <label for="start_date">{{ __('Start date') }}</label>
                        <div>
                            <input
                                id="start_date"
                                name="start_date"
                                type="date"
                                pattern="^([0-9]{4})-([0-9]{2})-([0-9]{2})$"
                                aria-describedby="start_date_error"
                            />
                            <x-input-error for="start_date" id="start_date_error"/>
                        </div>
                    </div>

                    <div>
                        <label for="end_date">{{ __('End date') }}</label>
                        <div>
                            <input
                                id="end_date"
                                name="end_date"
                                type="date"
                                pattern="^([0-9]{4})-([0-9]{2})-([0-9]{2})$"
                                aria-describedby="end_date_error"
                            />
                            <x-input-error for="end_date" id="end_date_error"/>
                        </div>
                    </div>

                </fieldset>

                <x-button type="submit">{{ __('File a request') }}</x-button>
            </form>
        </div>
    </section>
</x-app-layout>
