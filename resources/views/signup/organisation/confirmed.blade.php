<x-app-layout>
    <section class="layout-form">
        <div>
            <h1>{{ __('BRBA account request') }}</h1>

            <iframe src="{{route('signup.organisation.print')}}" style="display: none"></iframe>

            <div class="confirmation">
                <span>{{ __('Confirmation') }}:</span>
                <h2>{{ __("Your request is submitted successfully") }}</h2>
                <p>{{ __("Please print request to keep the invitation codes") }}</p>
                <p>{{ __("You have now completed the registration for your organisation. Hand out the invitation code(s) to the responsible physicians. This will allow them to sign up at aanmelden.brba.nl.") }}</p>
            </div>

            <a href="{{ route('signup.organisation.print') }}" class="button">{{ __('Print request') }}</a>
        </div>
    </section>
</x-app-layout>
