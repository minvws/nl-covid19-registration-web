<x-app-layout>
    <div class="flex-grow flex flex-col items-center px-4 pb-4 sm:pb-8">
        <div class="w-full sm:max-w-2xl">
            <h1 class="mb-4">
                {{ __('Register user') }}
            </h1>

            <form method="POST" action="{{ route(config('routes.users').'.store') }}" autocomplete="off">
                @csrf

                <div class="ro-content-panel">
                    <div class="ro-form-field">
                        <x-label for="name">
                            {{  __('Name') }}
                        </x-label>
                        <x-input id="name" name="name" type="text" :value="old('name')"
                            required autofocus autocomplete="off" />
                        @error('lot_number') <span class="text-red-500" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)">{{ $message }}</span>@enderror
                        <span class="text-red-500 block mt-2 inline hidden"></span>
                    </div>

                    <div class="ro-form-field mt-4">
                        <x-label for="email">
                            {{ __('Email') }}
                        </x-label>
                        <x-input id="email" name="email" type="email" :value="old('email')"
                            required autocomplete="off" />
                        @error('email')
                            <span class="text-red-500" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)">{{ $message }}</span>
                            @if(App\Models\User::whereEmail(old('email'))->whereOnboarded(false)->exists())
                            <a class="underline block mt-2" href="{{ route(config('routes.users').'.edit', App\Models\User::whereEmail(old('email'))->whereOnboarded(false)->first()) }}">{{__('Finish onboarding user') }}</a>
                            @endif
                        @enderror
                    </div>

                    <div class="flex items-center justify-end mt-4">
                        <x-button class="ml-4">
                            {{ __('Register') }}
                        </x-button>
                    </div>
                </div>
            </form>


            @if(App\Models\User::whereEmail(old('email'))->whereOnboarded(true)->exists())
            <h2 class="mt-4">
                {{ __('Manage existing user') }}
            </h2>
            {{-- TODO fix actual regenerate action --}}
            <form method="POST" action="{{ route(config('routes.users').'.regenerate', App\Models\User::whereEmail(old('email'))->whereOnboarded(true)->first()) }}">
                @csrf
                <div class="ro-content-panel">
                    <div class="ro-form-field">
                        <x-label for="email">
                            {{ __('Email') }}
                        </x-label>
                        <x-input disabled id="email" name="email" type="email"
                            value="{{ old('email') }}" required autocomplete="off" />
                    </div>
                    <div class="flex items-center justify-end mt-4">
                        <x-button class="ml-4">
                            {{ __('Regenerate password') }}
                        </x-button>
                    </div>
                </div>
            </form>
            @endif
        </div>
    </div>
</x-app-layout>
