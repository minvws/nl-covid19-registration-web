<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Register user') }}
        </h2>
    </x-slot>
    @if(Session::has('password'))
    <iframe srcdoc="<body onload='window.print()'>{{ Session::get('password') }}</body>" style="display: none"></iframe>
    @endif
    <div>
        <div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8">
            <div  class="md:grid md:grid-cols-3 md:gap-6">
                <div class="md:col-span-1">
                    <div class="px-4 sm:px-0">
                        <h3 class="text-lg font-medium text-gray-900">{{ __('2FA Credentials') }}</h3>

                        <p class="mt-1 text-sm text-gray-600">
                            {{ __('Have the user register the 2FA credentials via this QR code') }}
                        </p>
                    </div>
                </div>
                <div class="mt-5 md:mt-0 md:col-span-2">
                    <form method="POST" action="{{ route(config('routes.users').'.update', $user) }}" autocomplete="off">
                        @method('put')
                        @csrf
                        <div class="shadow overflow-hidden sm:rounded-md">
                            <div class="px-4 py-5 bg-white sm:p-6">
                                <h3 class="text-lg font-medium text-gray-900">{{ __('Please have :name scan this QR code to register his 2FA and have them read the resulting code to you.', ['name' => $user->name]) }}</h3>
                                <div class="grid grid-cols-6 gap-6">
                                    <div class="mt-4 dark:p-4 dark:w-56 dark:bg-white">
                                        {!! $user->twoFactorQrCodeSvg() !!}
                                    </div>
                                </div>
                                <div class="grid grid-cols-6 gap-6 mt-6">
                                    <div class="col-span-6 sm:col-span-4">
                                        <x-jet-label for="code" value="{{ __('Code') }}" />
                                        <x-jet-input id="code" class="block mt-1 w-full" type="text" inputmode="numeric" pattern="[0-9]*" name="code" required autofocus autocomplete="off" />
                                        @error('code') <span class="text-red-500" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)">{{ $message }}</span>@enderror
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
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
