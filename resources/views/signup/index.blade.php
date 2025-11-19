<x-app-layout>
    <section class="layout-form">
        <div>
            <h1>{{ __('BRBA account request') }}</h1>

            <p>{{ __('Would you like to use BRBA but you do not own a personal UZI card?') }}</p>

            <p>{{ __('The application process consists of three steps.') }}</p>

            <ol>
                <li>
                    <h2>{{ __('Register the institution') }}</h2>
                    <p>{{ __('The authorised signatory requests accesscodes for the responsible physician(s) on behalf of the institution. You give these invitation codes to the responsible physician(s).') }}</p>
                </li>
                <li>
                    <h2>{{ __('Request account:') }}</h2>
                    <p>{{ __('With the accesscode the responsible physician requests an account for BRBA.nl. Please indicate to which headquarters or branch office of the institution the data should be delivered.') }}</p>
                </li>

                <li>
                    <h2>{{ __('Application assessment:') }}</h2>
                    <p>{{ __('After approval the account information will be sent via courier. The account information will be handed to the addressee personally in the headquarters or branch office of the institution.') }}</p>
                </li>
            </ol>

            <div class="button-container">
                <a href="{{route('signup.organisation.index')}}" class="button">
                    {{ __('Step 1: Register the institution.') }}
                </a>

                <a href="{{route('signup.physician.index')}}" class="button">
                    {{ __('Step 2: Request account for physician(s)') }}
                </a>
            </div>
        </div>
    </section>
</x-app-layout>
