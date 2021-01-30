<x-app-layout>
    <div class="flex-grow flex flex-col items-center px-4 pb-4 sm:pb-8">
        <div class="w-full sm:max-w-2xl">
            <h1 class="mb-4">
                {{ __('UZI Whitelist') }}
            </h1>

            <form method="POST" action="{{ route('uzi-whitelist.store') }}" autocomplete="off">
                @csrf

                <p class="mb-4">
                    {{ __('Please enter the full name and UZI-number of a new registrator.')}}
                </p>
                <p class="mb-4 text-sm">
                    {{ __('A registrator can register vaccinations.')}}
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
                            {{ __('UZI-number') }}
                        </x-label>
                        <x-input id="uzi_number" name="uzi_number" type="text" :value="old('uzi_number')"
                                 required autocomplete="off" />
                        @error('uzi_number')
                        <span class="text-red-500" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="flex items-center justify-end mt-4">
                        <x-button class="ml-4">
                            {{ __('Register') }}
                        </x-button>
                    </div>
                </div>
            </form>

            <h1 class="mt-4">
                {{ __('Active UZI users') }}
            </h1>

            <div class="ro-content-panel">
                <ul>
                    @foreach($activeUsers as $uziWhitelist)
                        <li class="flex items-center pb-4 sm:pb-8">
                            <span class="flex-auto">{{ $uziWhitelist->name }}</span>
                            <div class="flex">
                                <form method="POST" action="{{ route('uzi-whitelist.toggle-active', $uziWhitelist->id) }}">
                                    @csrf
                                    <x-button class="ml-2">
                                        {{ __('Deactivate') }}
                                    </x-button>
                                </form>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>

            <h1 class="mt-4">
                {{ __('Disabled UZI users') }}
            </h1>

            <div class="ro-content-panel">
                <ul>
                    @foreach($inactiveUsers as $uziWhitelist)
                        <li class="flex items-center pb-4 sm:pb-8">
                            <span class="flex-auto">{{ $uziWhitelist->name }}</span>
                            <div class="flex">
                                <form method="POST" action="{{ route('uzi-whitelist.toggle-active', $uziWhitelist->id) }}">
                                    @csrf
                                    <x-button class="ml-2">
                                        {{ __('Activate') }}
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
