<x-app-layout>
    <section>
        <div>
            @if(Auth::user()->password_updated_at !== null)
            <h1>{{ __('Profile') }} <span>(id: {{ Auth::user()->profileId() }})</span></h1>
            <h2>{{ __('Update Password') }}</h2>
            @else
            <h1>{{ __('Activate account') }}</h1>

            <p>{{ __('Choose a new strong password to activate you account.') }}</p>
            <p>{{ __('Tip: a good password is long, easy to remember & type, but hard to guess. For example: unless someone who knows you well could guess it, "quantum danger banana bread puppy" is a good password.') }}</p>
            @endif

            <form
                class="horizontal-view help"
                method="post"
                action="{{ route('users.change-password') }}">
                @csrf
                <fieldset>
                    <legend>{{__('Password') }}</legend>
                    <div class="required">
                        <label for="current_password">{{ __('Current Password') }}</label>
                        <div>
                            <x-required />
                            <input
                                id="current_password"
                                name="current_password"
                                type="password"
                                required
                                autocomplete="current_password"
                                aria-describedby="current_password_error">
                            <x-input-error for="current_password" id="current_password_error" />
                        </div>
                    </div>

                    <div class="required">
                        <label for="password">{{ __('New Password') }}</label>
                        <div>
                            <x-required />
                            <input
                                id="password"
                                name="password"
                                type="password"
                                required
                                autocomplete="password"
                                aria-describedby="password_error password_requirements">
                            <x-collapsed-block-explanation label="{{ __('Password') }}">
                                <p>{{ __('Your password must adhere to the following rules:') }}</p>
                                <ul>
                                    <li>{{ __('It must be at least 14 characters long.') }}</li>
                                    <li>{{ __('Cannot be similar to your name or email address.') }}</li>
                                    <li>{{ __('Is not a "common" password.') }}</li>
                                    <li>{{ __('Cannot contain only numerics.') }}</li>
                                </ul>
                            </x-collapsed-block-explanation>
                            <x-input-error for="password" id="password_error" />
                        </div>
                    </div>

                    <div class="required">
                         <label for="password_confirmation">{{ __('Confirm Password') }}</label>
                         <div>
                             <x-required />
                             <input
                                 id="password_confirmation"
                                 name="password_confirmation"
                                 type="password"
                                 required
                                 autocomplete="password_confirmation"
                                 aria-describedby="password_confirmation_error">
                            <x-collapsed-block-explanation label="{{ __('Password') }}">
                                <p>{{ __('Your password must adhere to the following rules:') }}</p>
                                <ul>
                                    <li>{{ __('It must be at least 14 characters long.') }}</li>
                                    <li>{{ __('Cannot be similar to your name or email address.') }}</li>
                                    <li>{{ __('Is not a "common" password.') }}</li>
                                    <li>{{ __('Cannot contain only numerics.') }}</li>
                                </ul>
                            </x-collapsed-block-explanation>
                            <x-input-error for="password_confirmation" id="password_confirmation_error" />
                        </div>
                    </div>
                </fieldset>
                <button id="submitNewPassword">{{ __('Save') }}</button>
            </form>
        </div>
        @if(Auth::user()->password_updated_at !== null)
            <div>
                <h2>{{ __('Account close request') }}</h2>
                @if($user->hasUnresolvedNotifications())
                    <p class="explanation" role="group" aria-label="{{__('Explanation') }}">
                        <span>{{__('Explanation') }}:</span>
                        {{ __('You cannot close your account until you have resolved all outstanding notifications') }}
                    </p>
                @else
                    <p class="warning" role="group" aria-label="{{__('warning') }}">
                        <span>{{__('Warning') }}:</span>
                        {{ __('Account close info') }}
                    </p>
                @endif
                <form
                    class="horizontal-view"
                    method="post"
                    action="{{ route('users.close-account') }}">
                    @csrf
                    <fieldset>
                        <legend>{{__('Account details') }}</legend>
                        <div class="required">
                            <label for="email_confirmation">{{ __('Confirm Email') }}</label>
                            <div>
                                <x-required />
                                <input
                                    name="email_confirmation"
                                    id="email_confirmation"
                                    type="text"
                                    required
                                    autocomplete="new-password"
                                    aria-describedby="email_confirmation_error">
                                <x-input-error for="email_confirmation" id="email_confirmation_error" />
                            </div>
                        </div>
                        <div class="required">
                            <label for="close_password_confirmation">{{ __('Confirm Password') }}</label>
                            <div>
                                <x-required />
                                <input
                                    name="close_password_confirmation"
                                    id="close_password_confirmation"
                                    type="password"
                                    required
                                    autocomplete="new-password"
                                    aria-describedby="close_password_confirmation_error">
                                <x-input-error for="close_password_confirmation" id="close_password_confirmation_error" />
                            </div>
                        </div>
                        <div class="required checkbox">
                            <x-required />
                            <input
                                type="checkbox"
                                id="confirm-account-close"
                                name="confirm"
                                aria-describedby="confirmed_error"
                                value="1"
                                required>
                            <label for="confirm-account-close">{{ __('I understand that my account will be closed and I will not be able to login afterwards') }}</label>
                            <x-input-error for="confirm" id="confirmed_error" />
                        </div>
                    </fieldset>
                    <button>{{ __('Close my account') }}</button>
                </form>
            </div>
        @endif
    </section>
</x-app-layout>
