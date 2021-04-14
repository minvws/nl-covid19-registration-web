<div class="px-4 sm:flex justify-center items-center language" style="margin-left:auto">
    @auth
    {{ __("Logged in as") }}: {{ Auth::user()->name }} &bull;
    @endauth
    [ <a {{ cypress("lang-nl") }} href="{{route('changelang', ['locale' => 'nl'])}}">Nederlands</a> ]
    [ <a {{ cypress("lang-en") }} href="{{route('changelang', ['locale' => 'en'])}}">English</a> ]
</div>
