<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Notifications') }}
        </h2>
    </x-slot>
    <div>
        @php
            $first = true;
            /** @var \App\Models\UserNotification $notification */
        @endphp
        @foreach($notifications as $notification)
        <div class="pb-0 max-w-7xl mx-auto py-10 sm:px-6 lg:px-8">
            <div  class="md:grid md:grid-cols-3 md:gap-6">
                <div class="md:col-span-1">
                    @if($first)
                    <div class="px-4 sm:px-0">
                        <h3 class="text-lg font-medium text-gray-900">{{ __('Notifications') }}</h3>

                        <p class="mt-1 text-sm text-gray-600">
                            {{ __('Notification mean that data you have entered has failed to validate in one way or another.') }}
                        </p>
                    </div>
                    @endif
                </div>
                <div class="mt-5 md:mt-0 md:col-span-2">
                    <div class="shadow overflow-hidden sm:rounded-md">
                        <div class="px-4 py-5 bg-white sm:p-6">
                            {{ $notification->registered_at }}
                        </div>
                        <div class="px-4 py-5 bg-white sm:p-6">
                            {{ $notification->message }}
                        </div>
                        <div class="flex items-center justify-end px-4 py-3 bg-gray-50 sm:px-6">
                            @livewire('notification-resolved-form', ['notification' => $notification])
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @php $first = false; @endphp
        @endforeach
    </div>
</x-app-layout>
