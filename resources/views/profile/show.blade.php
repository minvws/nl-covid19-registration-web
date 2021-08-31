<x-app-layout>
    <article>
        <div>
            @if(Auth::user()->password_updated_at !== null)
            <h1>{{ __('Profile') }} <span>(id: {{ Auth::user()->profileId() }})</span></h1>
            <h1>{{ __('Update Password') }}</h1>
            @else
            <h1>{{ __('Activate account') }}</h1>

            <p>{{ __('Choose a new strong password to activate you account.') }}</p>
            <p>{{ __('Tip: a good password is long, easy to remember & type, but hard to guess. For example: unless someone who knows you well could guess it, "quantum danger banana bread puppy" is a good password.') }}</p>
            @endif

            <p>{{ __('Your password must adhere to the following rules:') }}</p>
            <ul>
                <li>{{ __('It must be at least 14 characters long.') }}</li>
                <li>{{ __('Cannot be similar to your name or email address.') }}</li>
                <li>{{ __('Is not a "common" password.') }}</li>
                <li>{{ __('Cannot contain only numerics.') }}</li>
            </ul>

            <form
                class="horizontal-view"
                method="post"
                action="{{ route(config('routes.users').'.change-password') }}">
                <div>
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

                <div>
                    <label for="password">{{ __('New Password') }}</label>
                    <div>
                        <x-required />
                        <input
                            id="password"
                            name="password"
                            type="password"
                            required
                            autocomplete="password"
                            aria-describedby="password_error">
                        <x-input-error for="password" id="password_error" />
                    </div>
                </div>

                <div>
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
                        <x-input-error for="password_confirmation" id="password_confirmation_error" />
                    </div>
                </div>
                <button {{ cypress('save_btn') }}>{{ __('Save') }}</button>
            </form>
        </div>
        @if(Auth::user()->password_updated_at !== null)
            <div>
                <h1>{{ __('Account close request') }}</h1>
                <div class="warning">
                    {{ __('Account close info') }}
                </div>
                <form
                    class="horizontal-view"
                    method="post"
                    action="{{ route(config('routes.users').'.close-account') }}">
                    <div>
                        <label for="email_confirmation">{{ __('Confirm Email') }}</label>
                        <div>
                            <x-required />
                            <input
                                name="email_confirmation"
                                type="text"
                                required
                                autocomplete="email_confirmation"
                                aria-describedby="email_confirmation_error">
                            <x-input-error for="email_confirmation" id="email_confirmation_error" />
                        </div>
                    </div>
                    <div>
                        <label for="close_password_confirmation">{{ __('Confirm Password') }}</label>
                        <div>
                            <x-required />
                            <input
                                name="close_password_confirmation"
                                type="password"
                                required
                                autocomplete="close_password_confirmation"
                                aria-describedby="close_password_confirmation_error">
                            <x-input-error for="close_password_confirmation" id="close_password_confirmation_error" />
                        </div>
                    </div>
                    <button>{{ __('Save') }}</button>
                </form>
            </div>
        @endif
    </article>
</x-app-layout>
