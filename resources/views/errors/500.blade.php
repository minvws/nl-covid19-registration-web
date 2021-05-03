<x-guest-layout>
    <section class="auth">
        <div>
            <div class="error">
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
</x-guest-layout>
