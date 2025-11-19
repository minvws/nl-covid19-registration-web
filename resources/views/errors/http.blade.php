<x-guest-layout>
    <section class="layout-authentication">
        <div>
            <div class="error" role="group" aria-label="{{__('error') }}">
                <span>{{__('Error') }}:</span>
                <h1>
                    {{ __('Error') }}
                    {{ __($code) }}
                </h1>
                <x-local-exception-messsage :exception="$exception ?? null" :message="__('Error')" />

                <a href="{{ '/login' }}">{{ __('Login') }}</a>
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
