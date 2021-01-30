<header class="w-full flex justify-center">
    @if (config('app.env') == "staging")
        <img src="/img/0705b77c-72d5-4c51-9f11-ef329863e2c2.svg" alt="Staging logo" class="ro-logo md:hidden" width="120" height="70" />
        <img src="/img/0705b77c-72d5-4c51-9f11-ef329863e2c2.svg" alt="Staging logo" class="ro-logo hidden md:inline-block" width="314" height="125" />
    @else
        <img src="/img/ro-logo-mobile.svg" alt="Rijksoverheid" class="ro-logo md:hidden" width="120" height="70" />
        <img src="/img/ro-logo.svg" alt="Rijksoverheid" class="ro-logo hidden md:inline-block" width="314" height="125" />
    @endif
</header>
