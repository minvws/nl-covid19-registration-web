<x-guest-layout>
    <div class="flex-grow flex flex-col items-center justify-center px-4 pb-3 sm:pb-6">
        <div class="w-full sm:max-w-xl">
            <h1 class="mb-4">
                {{ __('Error') }}
                {{ __(503) }}
            </h1>
            <h2>{{ $exception->getMessage() ?: __('Service Unavailable') }}</h2>
            <a href="{{ '/'.config('routes.login') }}">{{ __('Please wait a while') }}</a>
        </div>
    </div>
</x-guest-layout>
