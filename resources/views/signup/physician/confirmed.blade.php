<x-app-layout>
    <section class="layout-form">
        <div>
            <h1>{{ __('BRBA account request') }}</h1>

            <iframe src="{{route('signup.physician.print')}}" style="display: none"></iframe>

            <div class="confirmation">
                <span>{{ __('Confirmation') }}:</span>
                <h2>{{ __("Your request is submitted successfully") }}</h2>
                <p>{{ __("We will contact you as soon as possible") }}</p>
            </div>

            <a href="{{route('signup.physician.print')}}" class="button">{{ __('Print request') }}</a>
        </div>
    </section>
</x-app-layout>
