<x-app-layout>
    <section class="layout-form" id="print">
        <div>
            @if (count($organisation->getContacts()) == 1)
                <p>
                    {{ __('This is your access code. Give this to the medical officer responsible for registering the vaccinations. With this an account can be requested on https://aanmelden.brba.nl/arts') }}
                </p>
            @else
                <p>
                    {{ __('These are your access codes. Give these to the medical officer responsible for registering the vaccinations. they can request an account on https://aanmelden.brba.nl/arts') }}
                </p>
            @endif

            @include("components.organisation_data")
        </div>
    </section>
</x-app-layout>
