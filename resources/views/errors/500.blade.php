<x-guest-layout>
    <div class="flex-grow flex flex-col items-center justify-center px-4 pb-3 sm:pb-6">
        <div class="w-full sm:max-w-xl">
            <h1 class="mb-4">
                {{ __('Error') }}
                {{ __(500) }}
            </h1>
            <h2>{{ App::environment('production') ? __('Server Error') : $exception->getMessage() }}</h2>
            {{ __('Please let us know') }}
            <p>{{ __('Time of error') }} {{ now()->format('Y-m-d H:i:s') }}</p>
        </div>
    </div>
</x-guest-layout>
