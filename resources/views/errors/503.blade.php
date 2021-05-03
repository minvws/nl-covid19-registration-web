<x-guest-layout>
    <section class="auth">
        <div>
            <div class="error">
                <h1>
                    {{ __('Error') }}
                    {{ __(503) }}
                </h1>
                <p>{{ (App::isLocal() && !empty($exception->getMessage())) ? $exception->getMessage() : __('Service Unavailable') }}</p>
                {{ __('Please wait a while') }}
            </div>
        </div>
    </section>
</x-guest-layout>
