<x-guest-layout>
    <section class="layout-authentication">
        <div>
            <div class="error" role="group" aria-label="{{__('error') }}">
                <span>{{__('Error') }}:</span>
                <h1>
                    {{ __('Error') }}
                    {{ __(401) }}
                </h1>
                <x-local-exception-messsage :exception="$exception ?? null" :message="__('Unauthorized')" />
                <a href="{{ '/login' }}">{{ __('Get back to work') }}</a>
            </div>
        </div>
    </section>
</x-guest-layout>
