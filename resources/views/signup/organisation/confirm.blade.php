<x-app-layout>
    <section class="layout-form">
        <div>
            <h1>{{ __('BRBA account request') }}</h1>
            <p>{{ __("Check your request") }}</p>

            <form id="account-request" method="POST" action="{{ route('signup.organisation.store') }}" autocomplete="off">
                <h2>{{ __('BRBA account request') }}</h2>

                @csrf
                @include("components.organisation_data")

                <div class="button-container">
                    <button type="button" class="back secondary" id="backToForm">{{ __('Back to form') }}</button>
                    <button id="confirmForm">{{ __('Confirm request') }}</button>
                </div>
            </form>
        </div>
    </section>
</x-app-layout>
