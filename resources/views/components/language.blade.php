<div class="page-meta no-print">
    @auth
        <div class="login-meta">
            <p>{{ __("Logged in as") }}: {{ Auth::user()->name }} &bull;</p>
        </div>
    @endauth
    <div class="language">
        <a {{ cypress("lang-nl") }} href="{{route('changelang', ['locale' => 'nl'])}}">Nederlands</a>
        <a {{ cypress("lang-en") }} href="{{route('changelang', ['locale' => 'en'])}}">English</a>
    </div>
</div>
