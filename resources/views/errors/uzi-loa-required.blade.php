<x-guest-layout>
    <section class="auth">
        <div>
            <div class="error" role="group" aria-label="{{ __('error') }}">
                <span>@lang('Error')</span>
                <h1>
                    @lang('Error')
                    @lang(403)
                </h1>
                <p>@lang('The login level of the login method you are using does not meet the requirements of this application.')</p>
                <p>@lang('This application requires a login level:') <b>{{ $minimumLoa?->value }}</b></p>
                <p>@lang('Current login level:') <b>{{ $currentLoa?->value }}</b></p>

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
