<x-app-layout>
    <div class="flex-grow flex flex-col items-center px-4 pb-4 sm:pb-8">
        <div class="w-full sm:max-w-2xl">
            @if(Auth::user()->password_updated_at !== null)
            <h1 class="mb-4">
                {{ __('Profile') }} <small><small>(id: {{ Auth::user()->profileId() }})</small></small>
            </h1>

            <h2>{{ __('Update Password') }}</h2>
            @else
            <h1 class="mb-4">
                {{ __('Activate account') }}
            </h1>
            <p class="mb-4">{{ __('Choose a new strong password to activate you account.') }}</p>
            <p class="mb-4 text-sm">{{ __('Tip: a good password is long, easy to remember & type, but hard to guess. For example: unless someone who knows you well could guess it, "quantum danger banana bread puppy" is a good password.') }}</p>
            @endif

            <p class="mb-4">{{ __('Your password must adhere to the following rules:') }}</p>
            <ul class="mb-4 list-square list-inside">
                <li>{{ __('It must be at least 14 characters long.') }}</li>
                <li>{{ __('Cannot be similar to your name or email address.') }}</li>
                <li>{{ __('Is not a "common" password.') }}</li>
                <li>{{ __('Cannot contain only numerics.') }}</li>
            </ul>

            <form method="post" action="{{ route(config('routes.users').'.change-password') }}">
                @csrf
                <div class="ro-content-panel">
                    <div class="ro-form-field">
                        <label class="ro-label" for="current_password">{{ __('Current Password') }}</label>
                        <input class="ro-input" id="current_password" type="password" name="current_password" autocomplete="current_password">
                        @error('current_password')<span class="text-red-500">{{ $message }}</span>@enderror
                    </div>

                    <div class="ro-form-field mt-4">
                        <label class="ro-label" for="password">{{ __('New Password') }}</label>
                        <input class="ro-input" id="password" type="password" name="password" autocomplete="password">
                        @error('password')<span class="text-red-500">{{ $message }}</span>@enderror
                    </div>

                    <div class="ro-form-field mt-4">
                         <label class="ro-label" for="password_confirmation">{{ __('Confirm Password') }}</label>
                         <input class="ro-input" id="password_confirmation" type="password" name="password_confirmation" autocomplete="password_confirmation">
                        @error('password_confirmation')<span class="text-red-500">{{ $message }}</span>@enderror
                    </div>

                    <div class="flex items-center justify-end mt-4">
                        <button {{ cypress('save_btn') }} class="ro-button ml-4">
                            <span>{{ __('Save') }}</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
