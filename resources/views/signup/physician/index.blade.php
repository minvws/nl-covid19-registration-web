<x-app-layout>
    <section class="form-view">
        <div>
            <h1>{{ __('BRBA account request') }} - {{ __('Physician') }}</h1>

            <p>{{ __('Would you like to use BRBA, Did you receive an invitation code from your institution or company, or do you work as a self-employed physician? Register your account as a administrator here.') }}</p>

            <p>{{ __('Points of attention:') }}</p>

            <ul>
                <li>{{ __('The access code will be delivered to you personally if you work at an institution.') }}</li>
                <li>{{ __('Please add the location of your practice if you are self-employed.') }}</li>
                <li>{{ __('The courier will contact you about the delivery details.') }}</li>
                <li>{{ __('With the administrator account you can register or create registrator accounts for your colleagues or employees who will work under your responsibility.') }} {{ __('For more information see:') }} <a target="_blank" href="https://brba.nl/handleidingen/">https://brba.nl/handleidingen/</a></li>
                <li>{{ __('Would you like to register an institution, use: ') }}<a href="{{ route('signup.organisation.index') }}">{{ __('form for institutions')}}</a>.</li>
            </ul>

            <form id="physician-request" class="horizontal-view default" method="POST" action="{{ route('signup.physician.confirm') }}" autocomplete="off">
                @csrf
                <input type="hidden" name="pubkey" id="pubkey" value="{{ config('crypto.pubkey_client') }}">
                <input type="hidden" name="errors" value="{{ $errors }}" />
                <input type="hidden" name="organisation" value="{{ json_encode(old('organisation') ?? $organisation ?? []) }}" />

                <!-- Personal data physician -->
                <fieldset>
                    <legend>{{ __('Personal Data') }}</legend>

                    <div class="required">
                        <label for="name" class="required">{{ __('Name') }}</label>
                        <div>
                            <span class="nota-bene">{{ __('This field is required') }}</span>
                            <input id="name" name="name" type="text" autofocus autocomplete="off" required />
                        <x-error for="name" />
                        </div>
                    </div>

                    <div class="required">
                        <label for="bsn" class="required">{{ __('BSN') }}</label>
                        <div>
                            <span class="nota-bene">{{ __('This field is required') }}</span>
                            <input
                                id="bsn" name="bsn" type="text" inputmode="numeric"
                                minlength="8" maxlength="9"
                                pattern="[0-9]{8,9}" title="{{ __('Numeric BSN, 8 or 9 digits, no spaces or dots.') }}"
                                autocomplete="off"
                                required />
                            <x-error for="bsn" />
                        </div>
                    </div>

                    <div class="required">
                        <label for="email" class="required">{{ __('Email') }}</label>
                        <div>
                            <span class="nota-bene">{{ __('This field is required') }}</span>
                            <input id="email" name="email" type="email" autocomplete="off" required />
                            <x-error for="email" />
                        </div>
                    </div>

                    <div class="required">
                        <label for="phone" class="required">{{ __('Phone') }}</label>
                        <div>
                            <span class="nota-bene">{{ __('This field is required') }}</span>
                            <input id="phone" name="phone" type="tel" autocomplete="off" title="{{ __('Valid Dutch phone number, starts with (06, +31 of 0031)') }}" pattern="\s*(((\\+31|0|0031)6){1}[1-9]{1}[0-9]{7})$\s*" required />
                            <x-error for="phone" />
                        </div>
                    </div>

                    <div class="required">
                        <label for="expected_vaccinations" class="required">
                            {{ __('Expected number of vaccinations') }}
                        </label>
                        <div>
                            <span class="nota-bene">{{ __('This field is required') }}</span>
                            <input id="expected_vaccinations" name="expected_vaccinations" type="number" min=0 max=99999999 autocomplete="off" required />
                            <x-error for="expected_vaccinations" />
                        </div>
                    </div>

                    <fieldset class="grouped-choice-list" aria-labelledby="otp-legend">
                        <legend>{{ __('Invitation Code') }}</legend>
                        <div>
                            <input type="radio" id="type-no-otp" name="has_otp" value="0" class="ro-radio">
                            <label for="type-no-otp" class="pl-2">{{ __('I do not have an invitation code') }}</label>
                        </div>
                        <div>
                            <input type="radio" id="type-otp" name="has_otp" value="1" class="ro-radio">
                            <label for="type-otp" class="pl-2">{{ __('I have one or multiple invitation codes') }}</label>
                        </div>
                    </fieldset>
                </fieldset>

                <!-- Organisation, visible when has otp -->
                <fieldset class="visible-when-has-otp" id="organisations">
                    <legend>{{ __('Organisation(s)') }}</legend>

                    <button type="button" id="add-organisation">
                        {{ __("add extra organisation") }}
                    </button>

                    <template>
                        <fieldset class="organisation">
                            <legend>{{ __('Organisation') }}</legend>

                            <div class="required">
                                <label class="organisation_name">{{ __('Name') }}</label>
                                <div>
                                    <span class="nota-bene">{{ __('This field is required') }}</span>
                                    <input name="organisation_name" class="organisation_name" autocomplete="off" required />
                                </div>
                            </div
                            >
                            <div class="required">
                                <label class="organisation_code">{{ __('Activation code') }}</label>
                                <div>
                                    <span class="nota-bene">{{ __('This field is required') }}</span>
                                    <div class="line-element">
                                        <input name="organisation_code" class="organisation_code" autocomplete="off" required />
                                        <button type="button" class="ro-icon ro-icon-close remove" disabled>
                                            {{ __('Remove') }}
                                        </button>
                                        <p class="hidden error"></p>
                                    </div>
                                </div>
                            </div>

                            <p class="hidden error"></p>
                        </fieldset>
                    </template>
                </fieldset>

                <!-- Practice, visible when no otp -->
                <fieldset class="visible-when-no-otp">
                    <legend>{{ __('Practice') }}</legend>

                    <div class="required">
                        <label for="practice_name">{{ __('Practice name') }}</label>

                        <div>
                            <span class="nota-bene">{{ __('This field is required') }}</span>
                            <input id="practice_name" name="practice_name" type="text" autocomplete="off" required />
                            <x-error for="practice_name" />
                        </div>
                    </div>

                    <div class="required">
                        <label for="commerce_number">{{ __('Commerce Number') }}</label>
                        <div>
                            <span class="nota-bene">{{ __('This field is required') }}</span>
                            <input id="commerce_number" name="commerce_number" type="text" autocomplete="off" required />
                            <x-error for="commerce_number" />
                        </div>
                    </div>

                    <div class="required">
                        <label for="zipcode">{{ __('Zipcode') }}</label>
                        <div>
                            <span class="nota-bene">{{ __('This field is required') }}</span>
                            <input id="zipcode" name="zipcode" type="text" minlength="6" maxlength="7" pattern="\s*[1-9][0-9]{3}\s?[a-zA-Z]{2}\s*" title="{{ __('Zipcode in 1000AA format') }}" autocomplete="off" required/>
                            <x-error for="zipcode" />
                        </div>
                     </div>

                    <div class="required">
                        <label for="house_number">{{ __('House number') }}</label>
                        <div>
                            <span class="nota-bene">{{ __('This field is required') }}</span>
                            <input id="house_number" name="house_number" type="text" autocomplete="off" required/>
                            <x-error for="house_number" />
                        </div>
                    </div>

                    <div class="required">
                        <label for="practice_phone">{{ __('Phone') }}</label>
                        <div>
                            <span class="nota-bene">{{ __('This field is required') }}</span>
                            <input id="practice_phone" name="practice_phone" type="tel" autocomplete="off" title="{{ __('Valid Dutch phone number, starts with (06, +31 of 0031)') }}" pattern="\s*(((\\+31|0|0031)6){1}[1-9]{1}[0-9]{7})$\s*" required />
                            <x-error for="practice_phone" />
                        </div>
                    </div>
                </fieldset>

                <!-- Practice -->
                <fieldset>
                    <legend>{{ __('Delivery location') }}</legend>

                    <p class="explanation">{{ __('The login details will be delivered at the company headquarters or branch office, as registered at the chamber of commerce. Please indicate your preferred location. Once the application has been sent the address can not be changed.') }}</p>

                    <div class="required">
                        <label for="delivery_name" class="required">
                            {{ __('Name') }}
                        </label>
                        <div>
                            <span class="nota-bene">{{ __('This field is required') }}</span>
                            <input id="delivery_name" name="delivery_name" type="text" autocomplete="off" required />
                            <x-error for="delivery_name" />
                        </div>
                    </div>

                    <div class="required">
                        <label for="delivery_zipcode" class="required">
                            {{ __('Zipcode') }}
                        </label>
                        <div>
                            <span class="nota-bene">{{ __('This field is required') }}</span>
                            <input id="delivery_zipcode" name="delivery_zipcode" type="text" minlength="6" maxlength="7" pattern="\s*[1-9][0-9]{3}\s?[a-zA-Z]{2}\s*" title="{{ __('Zipcode in 1000AA format') }}" autocomplete="off" required />
                            <x-error for="delivery_zipcode" />
                        </div>
                    </div>

                    <div class="required">
                        <label for="delivery_house_number" class="required">
                            {{ __('House number') }}
                        </label>

                        <div>
                            <span class="nota-bene">{{ __('This field is required') }}</span>
                            <input id="delivery_house_number" name="delivery_house_number" type="text" autocomplete="off" required />
                            <x-error for="delivery_house_number" />
                        </div>
                    </div>
                </fieldset>
                <button disabled id="submit">{{ __('Send request') }}</button>
            </form>
        </div>
    </div>
</x-app-layout>
