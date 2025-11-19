<div class="page-meta no-print">
    @auth
        <div class="login-meta">
            <p>
                {{ __("Logged in as") }}: {{ Auth::user()->name }}
                @if (Auth::user()->organisation) ({{ Auth::user()->organisation->label }} {{ Auth::user()->organisation->agb_code }})@endif
            </p>
        </div>
    @endauth
    <div class="language">
        <a lang="nl" hreflang="nl" href="{{route('changelang', ['locale' => 'nl'])}}" aria-current="{{ app()->getLocale() == 'nl' ? 'true' : 'false' }}">Nederlands</a>
        <a lang="en" hreflang="en" href="{{route('changelang', ['locale' => 'en'])}}" aria-current="{{ app()->getLocale() == 'en' ? 'true' : 'false' }}">English</a>
    </div>
</div>
