<header class="w-full flex justify-center">
    @if (config('app.env') == "staging")
        <a href="?logo={{ Session::get('logo') ? 0 : 1 }}">
    @endif

    @if (Session::get('logo') and config('app.env') == "staging")
        <img src="/img/0705b77c-72d5-4c51-9f11-ef329863e2c2.svg" alt="Staging logo" class="ro-logo md:hidden" width="120" height="70" />
        <img src="/img/0705b77c-72d5-4c51-9f11-ef329863e2c2.svg" alt="Staging logo" class="ro-logo hidden md:inline-block" width="314" height="125" />
    @else
        @if(config('app.mode') == 'ZKVI')
        <img src="/img/zkvi_logo.svg" alt="ZKVI" class="md:hidden" width="100" height="70" />
        <img src="/img/zkvi_logo.svg" alt="ZKVI" class="hidden md:inline-block" width="180" height="125" />
        @else
        <img src="/img/ro-logo-mobile.svg" alt="Rijksoverheid" class="ro-logo md:hidden" width="120" height="70" />
        <img src="/img/ro-logo.svg" alt="Rijksoverheid" class="ro-logo hidden md:inline-block" width="314" height="125" />
        @endif
    @endif

    @if (config('app.env') == "staging")
        </a>
    @endif
</header>
