<x-guest-layout>
    <section class="auth">
        <div>
            <h1>{{ __('Reset credentials') }}</h1>

            <div class="explanation">
                <p>{{ __('Do you have an admin account ?', [ 'app_name' => config('app.name') ]) }}</p>
            </div>

            
            <form
                class="horizontal-view"
                method="POST"
                action="{{ route('password.request.post') }}"
                autocomplete="off">
                <x-validation-errors />

                @if (session('status'))
                    <div>{{ session('status') }}</div>
                @endif

                <div>
                    <label for="email">{{ __('Email') }}</label>
                    <input id="email" type="email" name="email" :value="old('email')" required @if(config('app.mode') == 'ZKVI') autocomplete="off" @else autocomplete="email" @endif autofocus>
                </div>

                <x-button>{{ __('Submit') }}</x-button>
            </form>
        </div>
    </div>
</x-guest-layout>
