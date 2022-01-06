<x-error-layout>
    <section class="auth">
        <div>
            <div class="error" role="group" aria-label="{{__('error') }}">
                <span>{{__('Error') }}:</span>
                <h1>
                    {{ __('Error') }}
                    {{ __(500) }}
                </h1>
                <p>{{ (App::isLocal() && !empty($exception->getMessage())) ? $exception->getMessage() : __('Server Error') }}</p>
                {{ __('Please let us know') }}
                <p>{{ __('Time of error') }} {{ now()->format('Y-m-d H:i:s') }}</p>
            </div>
        </div>
    </section>
</x-error-layout>
