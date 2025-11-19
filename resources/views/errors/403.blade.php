<x-guest-layout>
    <section class="layout-authentication">
        <div>
            <div class="error" role="group" aria-label="{{__('error') }}">
                <span>{{__('Error') }}:</span>
                <h1>
                    {{ __('Error') }}
                    {{ __(403) }}
                </h1>
                <x-local-exception-messsage :exception="$exception ?? null" :message="__('Forbidden')" />

                @if (env('FEATURE_AUTH_UZI'))
                    @php $uziInfo = App::get(\MinVWS\PUZI\UziReader::class)->getDataFromRequest($request); @endphp
                            <table>
                                <caption>@lang('UZI details')</caption>
                                <tr><td>@lang('UZI card detected:')</td><td>{{ $uziInfo ? __("Yes") : __("No") }}</td></tr>
                @if ($uziInfo)
                                <tr><td>@lang('Card number:')</td><td>{{ $uziInfo->getUziNumber() }} ({{ $uziInfo->getCardType() }})</td></tr>
                                <tr><td>@lang('Subscription number:')</td><td>{{ $uziInfo->getSubscriberNumber() }}</td></tr>
                                <tr><td>@lang('Name:')</td><td>{{ $uziInfo->getGivenName() }} {{ $uziInfo->getSurname() }}</td></tr>
                                <tr><td>@lang('Role:')</td><td>{{ $uziInfo->getRole() }}</td></tr>
                @endif
                            </table>
                @endif

                <a href="{{ '/login' }}">{{ __('Get back to work') }}</a>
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
