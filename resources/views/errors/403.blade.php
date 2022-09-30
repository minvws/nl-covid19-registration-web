<x-guest-layout>
    <section class="auth">
        <div>
            <div class="error" role="group" aria-label="{{__('error') }}">
                <span>{{__('Error') }}:</span>
                <h1>
                    {{ __('Error') }}
                    {{ __(403) }}
                </h1>
                <p>{{ (App::isLocal() && !empty($exception->getMessage())) ? $exception->getMessage() : __('Forbidden') }}</p>
                <a href="{{ '/'.config('routes.login') }}">{{ __('Get back to work') }}</a>
                <div class="logout">
                    <form method="post" action="{{ route('logout') }}" class="line-form">
                        @csrf
                        <input type="submit" value="{{ __('Logout') }}" />
                    </form>
                </div>
            </div>
        </div>
    </section>
</x-guest-layout>
