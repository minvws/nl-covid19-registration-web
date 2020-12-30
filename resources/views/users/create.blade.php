<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Register user') }}
        </h2>
    </x-slot>
    <div>
        <div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8">
            <div  class="md:grid md:grid-cols-3 md:gap-6">
                <div class="md:col-span-1">
                    <div class="px-4 sm:px-0">
                        <h3 class="text-lg font-medium text-gray-900">{{ __('User details') }}</h3>

                        <p class="mt-1 text-sm text-gray-600">
                            {{ __('This is where basic user information is registered') }}
                        </p>
                    </div>
                </div>

                <div class="mt-5 md:mt-0 md:col-span-2">
                    <form method="POST" action="{{ route(config('routes.users').'.store') }}" autocomplete="off">
                        @csrf
                        <div class="shadow overflow-hidden sm:rounded-md">
                            <div class="px-4 py-5 bg-white sm:p-6">
                                <div class="grid grid-cols-6 gap-6">
                                    <div class="col-span-6 sm:col-span-4">
                                        <x-jet-label for="name" value="{{ __('Name') }}" />
                                        <x-jet-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="off" />
                                        @error('name') <span class="text-red-500" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="col-span-6 sm:col-span-4">
                                        <x-jet-label for="email" value="{{ __('Email') }}" />
                                        <x-jet-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="off" />
                                        @error('email')
                                            <span class="text-red-500" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)">{{ $message }}</span>
                                            @if(App\Models\User::whereEmail(old('email'))->whereOnboarded(false)->exists())
                                            <a class="underline block mt-2" href="{{ route(config('routes.users').'.edit', App\Models\User::whereEmail(old('email'))->whereOnboarded(false)->first()) }}">{{__('Finish onboarding user') }}</a>
                                            @endif
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center justify-end px-4 py-3 bg-gray-50 text-right sm:px-6">
                                <x-jet-button class="ml-4">
                                    {{ __('Register') }}
                                </x-jet-button>
                            </div>
                        </div>
                    </form>

                    @if(App\Models\User::whereEmail(old('email'))->whereOnboarded(false)->exists())
                    <form name="regen" id="regen" method="POST" action="{{ route(config('routes.users').'.regenerate', App\Models\User::whereEmail(old('email'))->whereOnboarded(false)->first()) }}">
                        @csrf
                        <a class="underline block mt-2" href="#" onclick="document.regen.submit();">{{__('Regenerate password') }}</a>
                    </form>
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
