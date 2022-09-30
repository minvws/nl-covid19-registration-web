<x-app-layout>
    <section class="form-view">
        <div>
            <h1>{{ __('BRBA account request') }} - {{ __('Organisation') }}</h1>
            <p>{{ __('A BRBA account can be used to register vaccinations. Follow the instructions to submit the application.') }}</p>

            <ul>
                <li>{{ __('On behalf of the institution the authorised signatory fills in the complete form.') }}</li>
                <li>{{ __('After completing the form the authorised signatory revieves the accesscodes to create the number of requested administrator accounts once.') }}</li>
                <li>{{ __('Give these one-time codes to the physician(s) responsible for creating the administrator accounts.') }}</li>
                <li>{{ __('The physician(s) can request the administrator accounts with these one-off codes.')}}</li>
                <li>{{ __('Are you a general practitioner or a self-employed physician? Use the: ') }}<a href="{{ route('signup.physician.index') }}">{{ __('form for physicians') }}</a>.</li>
            </ul>

            <form id="organisation-request" method="POST" action="{{ route('signup.organisation.confirm') }}" autocomplete="off" class="horizontal-view">
                @csrf
                <input type="hidden" name="pubkey" id="pubkey" value="{{ config('crypto.pubkey_client') }}">
                <input type="hidden" name="contact" value="{{ json_encode(old('contact') ?? $contact ?? []) }}" />

                <fieldset>
                    <legend>{{ __('Organisation') }}</legend>

                    <div class="required">
                        <label for="company">{{ __('Company') }}</label>
                        <div>
                            <span class="nota-bene">{{ __('This field is required') }}</span>
                            <input id="company" name="company" type="text" autofocus autocomplete="off" required/>
                            <x-error for="company" />
                        </div>
                    </div>

                    <div class="required">
                        <label for="category">{{ __('Category') }}</label>
                        <div>
                            <span class="nota-bene">{{ __('This field is required') }}</span>
                            <select id="category" name="category" autocomplete="off" required>
                                @foreach (config('organisation.categories') as $org)
                                    <option value="{{ $org }}">{{ $org }}</option>
                                    {{ $org }}
                                @endforeach
                            </select>
                        </div>
                        <x-error for="category" />
                    </div>

                    <div class="required">
                        <label for="commerce_number">{{ __('Commerce Number') }}</label>
                        <div>
                            <span class="nota-bene">{{ __('This field is required') }}</span>
                            <input id="commerce_number" name="commerce_number" type="text" autocomplete="off" required/>
                            <x-error for="commerce_number" />
                        </div>
                    </div>

                    <div class="required">
                        <label for="zipcode">{{ __('Zipcode') }}</label>
                        <div>
                            <span class="nota-bene">{{ __('This field is required') }}</span>
                            <input id="zipcode" name="zipcode" type="text" minlength="6" maxlength="7" pattern="\s*[1-9][0-9]{3}\s?[a-zA-Z]{2}\s*" title="{{ __('Zipcode in 1000AA format') }}" autocomplete="off" required />
                            <x-error for="zipcode" />
                        </div>
                    </div>

                    <div class="required">
                        <label for="house_number">{{ __('House number') }}</label>
                        <div>
                            <span class="nota-bene">{{ __('This field is required') }}</span>
                            <input id="house_number" name="house_number" type="text" autocomplete="off" required />
                            <x-error for="house_number" />
                        </div>
                    </div>

                    <div class="required">
                        <label for="phone">{{ __('Phone') }}</label>
                        <div>
                            <span class="nota-bene">{{ __('This field is required') }}</span>
                            <input id="phone" name="phone" type="tel" autocomplete="off" title="{{ __('Valid Dutch phone number, starts with (06, +31 of 0031)') }}" pattern="\s*(((\\+31|0|0031)6){1}[1-9]{1}[0-9]{7})$\s*" required />
                            <x-error for="phone" />
                        </div>
                    </div>
                </fieldset>

                <fieldset>
                    <legend>{{ __('Authorised Signatory') }}</legend>
                    <p class="explanation">{{__('This is the authorized signatory that will be contacted for verification.')}}</p>

                    <div class="required">
                        <label for="signatory_name">{{ __('Name signatory') }}</label>
                        <div>
                            <span class="nota-bene">{{ __('This field is required') }}</span>
                            <input id="signatory_name" name="signatory_name" type="text" autocomplete="off" required />
                            <x-error for="signatory_name" />
                        </div>
                    </div>

                    <div class="required">
                        <label for="signatory_email">{{ __('Email signatory') }}</label>
                        <div>
                            <span class="nota-bene">{{ __('This field is required') }}</span>
                            <input id="signatory_email" name="signatory_email" type="email" autocomplete="off" required />
                            <x-error for="signatory_email" />
                        </div>
                    </div>

                    <div class="required">
                        <label for="signatory_phone">{{ __('Phone signatory') }}</label>
                        <div>
                            <span class="nota-bene">{{ __('This field is required') }}</span>
                            <input id="signatory_phone" name="signatory_phone" type="tel" autocomplete="off" title="{{ __('Valid Dutch phone number, starts with (06, +31 of 0031)') }}" pattern="\s*(((\\+31|0|0031)6){1}[1-9]{1}[0-9]{7})$\s*" required />
                            <x-error for="signatory_phone" />
                        </div>
                    </div>
                </fieldset>

                <fieldset id="contacts">
                    <legend>{{ __('Contacts') }}</legend>

                    <x-error for="contact" />

                    <button type="button" id="add-contact">
                        {{ __("add extra physician") }}
                    </button>

                    <template>
                        <fieldset class="contact">
                            <legend>{{ __('Physician') }}</legend>

                            <div class="required">
                                <label class="contact_name">{{ __('Name') }}</label>
                                <div>
                                    <span class="nota-bene">{{ __('This field is required') }}</span>
                                    <input name="contact_name" class="contact_name" autocomplete="off" required />
                                    <p class="error hidden"></p>
                                </div>
                            </div>

                            <div class="required">
                                <label class="contact_function">{{ __('Function') }}</label>
                                <div>
                                    <span class="nota-bene">{{ __('This field is required') }}</span>
                                    <div class="line-element">
                                        <input name="contact_function" class="contact_function" autocomplete="off" required />
                                        <button type="button" class="secondary ro-icon ro-icon-close remove">
                                            {{ __('Remove') }}
                                        </button>
                                    </div>
                                    <p class="error hidden"></p>
                                </div>
                            </div>

                        </fieldset>
                    </template>
                </fieldset>

                <fieldset>
                    <legend>{{ __('Vaccinations') }}</legend>
                    <div class="required">
                        <label for="expected_vaccinations">{{ __('Expected number of vaccinations') }}</label>
                        <div>
                            <span class="nota-bene">{{ __('This field is required') }}</span>
                            <input id="expected_vaccinations" name="expected_vaccinations" type="number" min=0 max=99999999 autocomplete="off" required />
                            <x-error for="expected_vaccinations" />
                        </div>
                    </div>

                    <button id="submitForm">{{ __('Send request') }}</button>
                </fieldset>
            </form>
        </div>
    </section>

</x-app-layout>
