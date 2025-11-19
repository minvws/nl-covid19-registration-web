<x-guest-layout>
    <section class="layout-authentication">
        <div>
            <h1>{{ __('Reset credentials') }}</h1>

            <div class="explanation">
                <span>{{ __('Explanation') }}:</span>
                <p>{{ __('Do you have an admin account ?', [ 'app_name' => config('app.name') ]) }}</p>
            </div>


            <form
                class="horizontal-view"
                method="POST"
                action="{{ route('password.request.post') }}"
                autocomplete="off">
                <x-validation-errors />
                @csrf
                @if (session('status'))
                    <div>{{ session('status') }}</div>
                @endif

                <div class="required">
                    <label for="email">{{ __('Email') }}</label>
                    <input id="email" type="email" name="email" :value="old('email')" required @if(config('app.mode') == 'ZKVI') autocomplete="off" @else autocomplete="email" @endif autofocus>
                </div>

                <x-button>{{ __('Submit') }}</x-button>
            </form>
        </div>
    </div>
</x-guest-layout>
