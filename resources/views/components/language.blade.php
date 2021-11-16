<div class="page-meta no-print">
    @auth

        <div class="login-meta">
            <p>{{ __("Logged in as") }}: {{ Auth::user()->name }} &bull; @if (Auth::user()->organisation) ({{ Auth::user()->organisation->label }} {{ Auth::user()->organisation->agb_code }}) &bull; @endif </p>
        </div>
    @endauth
    <div class="language">
        <a href="{{route('changelang', ['locale' => 'nl'])}}">Nederlands</a>
        <a href="{{route('changelang', ['locale' => 'en'])}}">English</a>
    </div>
</div>
