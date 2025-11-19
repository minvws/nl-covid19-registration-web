<x-guest-layout>
    <section class="layout-authentication">
        <div>
            <div class="error" role="group" aria-label="{{__('error') }}">
                <span>{{__('Error') }}:</span>
                <h1>
                    {{ __('Error') }}
                    {{ __(429) }}
                </h1>
                <x-local-exception-messsage :exception="$exception ?? null" :message="__('Too Many Requests')" />
                <a href="{{ '/login' }}">{{ __('Please wait a while') }}</a>
            </div>
        </div>
    </section>
</x-guest-layout>
