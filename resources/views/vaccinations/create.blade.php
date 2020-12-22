<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Register vaccination') }}
        </h2>
    </x-slot>
    <div>
        <div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8">
            <div  class="md:grid md:grid-cols-3 md:gap-6">
                <div class="md:col-span-1">
                    <div class="px-4 sm:px-0">
                        <h3 class="text-lg font-medium text-gray-900">{{ __('Vaccination details') }}</h3>

                        <p class="mt-1 text-sm text-gray-600">
                            {{ __('This is where vaccination information is registered') }}
                        </p>
                    </div>
                </div>

                <div class="mt-5 md:mt-0 md:col-span-2">
                    <form id="banaan" method="POST" action="{{ route(config('routes.vaccinations').'.store') }}" autocomplete="off">
                        @csrf
                        <input type="hidden" name="pubkey" id="pubkey" value="{{ config('crypto.pubkey_client') }}">
                        @error('pubkey') <span class="text-red-500" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)">{{ $message }}</span>@enderror
                        <div class="shadow overflow-hidden sm:rounded-md">
                            <div class="px-4 py-5 bg-white sm:p-6">
                                <div class="grid grid-cols-6 gap-6">
                                    <div class="col-span-6 sm:col-span-4">
                                        <label class="block font-medium text-sm text-gray-700" for="bsn">
                                            {{ __('BSN') }}
                                        </label>

                                        <input onchange="window.resetNotificationPolling()" class="form-input rounded-md shadow-sm mt-1 block w-full" id="bsn" name="bsn" type="number" inputmode="numeric" pattern="[0-9]*" autofocus="autofocus" autocomplete="off">
                                        @error('bsn') <span class="text-red-500" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)">{{ $message }}</span>@enderror
                                        <span class="text-red-500 block mt-2 inline hidden"></span>
                                    </div>
                                    <div class="col-span-6 sm:col-span-4">
                                        <label class="block font-medium text-sm text-gray-700" for="serial">
                                            {{  __('Serial') }}
                                        </label>

                                        <input onchange="window.resetNotificationPolling()" class="form-input rounded-md shadow-sm mt-1 block w-full" id="serial" name="serial" type="text" autocomplete="off">
                                        @error('serial') <span class="text-red-500" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)">{{ $message }}</span>@enderror
                                        <span class="text-red-500 block mt-2 inline hidden"></span>
                                    </div>
                                    <div class="col-span-6 sm:col-span-4">
                                        <label class="block font-medium text-sm text-gray-700" for="serial">
                                            {{  __('Location') }}
                                        </label>

                                        <input onchange="window.resetNotificationPolling()" class="form-input rounded-md shadow-sm mt-1 block w-full" id="location" name="location" type="text" autocomplete="off">
                                        @error('location') <span class="text-red-500" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)">{{ $message }}</span>@enderror
                                        <span class="text-red-500 block mt-2 inline hidden"></span>
                                    </div>
                                    <div class="col-span-6 sm:col-span-4">
                                        <label class="block font-medium text-sm text-gray-700" for="note">
                                            {{ __('Note') }}
                                        </label>

                                        <textarea onchange="window.resetNotificationPolling()" class="form-input rounded-md shadow-sm mt-1 block w-full" id="note" name="note" autocomplete="off"></textarea>
                                        @error('note') <span class="text-red-500" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)">{{ $message }}</span>@enderror
                                        <span class="text-red-500 block mt-2 inline hidden"></span>
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center justify-end px-4 py-3 bg-gray-50 text-right sm:px-6">
                                <button onclick="register(event)" type="submit" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:shadow-outline-gray disabled:opacity-25 transition ease-in-out duration-150">
                                    {{ __('Register') }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
