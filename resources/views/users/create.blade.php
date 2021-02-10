<x-app-layout>
    <div class="flex-grow flex flex-col items-center px-4 pb-4 sm:pb-8">
        <div class="w-full sm:max-w-2xl">
            <h1 class="mb-4">
                {{ __('Register user') }}
            </h1>

            <form method="POST" action="{{ route(config('routes.users').'.store') }}" autocomplete="off">
                @csrf

                <p class="mb-4">
                    {{ __('Please enter the full name and email address of a new registrator.')}}
                </p>
                <p class="mb-4 text-sm">
                    {{ __('A registrator can register vaccinations.')}}
                    {{ __('Please ensure this person is standing next to you and has installed the authenticator app to scan the QR code.')}}
                    {{ __('You will not be able to use your own email address again here.')}}
                    {{ __('If you want to read the instruction manual first, please click here')}} <a href="https://docs.brba.eu/handleidingen/" target="_blank" rel="noreferrer">https://docs.brba.eu/handleidingen/</a>
                </p>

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
                            <span class="flex flex-grow w-full ro-error-panel inline p-4" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 6000)">
                                <span class="flex-2 icon mr-4"></span>
                                <p class="flex-grow text">{{ $message }}</p>
                            </span>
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

            <h1 class="mt-4">
                {{ __('Active users') }}
            </h1>

            <div class="ro-content-panel">
                <ul>
                    @foreach($activeUsers as $user)
                    <li class="flex items-center pb-4 sm:pb-8">
                        <span class="flex-auto">{{ $user->email }}</span>
                        <div class="flex">
                            <form method="POST" action="{{ route(config('routes.users').'.toggle-active', $user->id) }}">
                                @csrf
                                <x-button class="ml-2">
                                    {{ __('Deactivate') }}
                                </x-button>
                            </form>
                            <form method="POST" action="{{ route(config('routes.users').'.reset-2fa', $user->id) }}">
                                @csrf
                                <x-button class="ml-2">
                                    {{ __('Reset 2FA') }}
                                </x-button>
                            </form>
                            <form method="POST" action="{{ route(config('routes.users').'.reset-pass', $user->id) }}">
                                @csrf
                                <x-button class="ml-2">
                                    {{ __('Reset password') }}
                                </x-button>
                            </form>
                            <form method="POST" action="{{ route(config('routes.users').'.delete-session', $user->id) }}">
                                @csrf
                                <x-button class="ml-2">
                                    {{ __('Delete session') }}
                                </x-button>
                            </form>
                        </div>
                    </li>
                    @endforeach
                </ul>
            </div>

            <h1 class="mt-4">
                {{ __('Inactive users') }}
            </h1>

            <div class="ro-content-panel">
                <ul>
                    @foreach($inactiveUsers as $user)
                    <li class="flex items-center pb-4 sm:pb-8">
                        <span class="flex-auto">{{ $user->email }}</span>
                        <div class="flex">
                            <form method="POST" action="{{ route(config('routes.users').'.toggle-active', $user->id) }}">
                                @csrf
                                <x-button class="ml-2">
                                    {{ __('Activate') }}
                                </x-button>
                            </form>
                            <form method="POST" action="{{ route(config('routes.users').'.reset-2fa', $user->id) }}">
                                @csrf
                                <x-button class="ml-2">
                                    {{ __('Reset 2FA') }}
                                </x-button>
                            </form>
                            <form method="POST" action="{{ route(config('routes.users').'.reset-pass', $user->id) }}">
                                @csrf
                                <x-button class="ml-2">
                                    {{ __('Reset password') }}
                                </x-button>
                            </form>
                            <form method="POST" action="{{ route(config('routes.users').'.delete-session', $user->id) }}">
                                @csrf
                                <x-button class="ml-4">
                                    {{ __('Delete session') }}
                                </x-button>
                            </form>
                        </div>
                    </li>
                    @endforeach
                </ul>
            </div>

        </div>
    </div>

</x-app-layout>
