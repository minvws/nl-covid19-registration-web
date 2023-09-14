<x-guest-layout>
    <section class="auth">
        <div>
            <div class="error" role="group" aria-label="{{__('error') }}">
                <span>@lang('Error')</span>
                <h1>
                    @lang('Error')
                    @lang(403)
                </h1>
                <p>@lang('You are currently not in the UZI-pilot.<br>Do you want to join the UZI-pilot? Send an email with the request that you want to join the UZI-pilot to') <a href="mailto:info-uzi@minvws.nl">info-uzi@minvws.nl</a>.</p>
                <a href="{{ '/login' }}">@lang('Get back to work')</a>

                <div class="logout">
                    <form method="post" action="{{ route('logout') }}" class="line-form">
                        @csrf
                        <input type="submit" value="{{ __('Logout') }}" />
                    </form>
                </div>
            </div>
            <div>
                <h2>@lang('Did you mean sign in with UZI-pas?')</h2>
                <a href="{{ route('uzi.login') }}" class="button uzi-button">
                    <img src="{{ asset('img/uzipas.png') }}" alt="">
                    @lang('Click here to sign in with UZI-pas')</a>
            </div>
        </div>
    </section>
</x-guest-layout>
