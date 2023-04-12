<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', '') }}</title>
        <link rel="preload" href="{{ asset('img/ro-logo.svg') }}" as="image">
        <link rel="preload" href="{{ asset('fonts/RO-SansWebText-Regular.woff2') }}" as="font" type="font/woff2" crossorigin>
        <link rel="preload" href="{{ asset('fonts/RO-SansWebText-Bold.woff2') }}" as="font" type="font/woff2" crossorigin>
        <link rel="preload" href="{{ asset('fonts/ro-icons-3.6.woff') }}" as="font" type="font/woff2" crossorigin>
        <link rel="stylesheet" href="{{ asset('css/app.css') }}">
        <link rel="stylesheet" type="text/css" media="print" href="{{ asset('css/print.css') }}">
        @if(config('app.mode') == 'ZKVI')
        <link rel="shortcut icon" href="{{ asset('img/favicon-zkvi.ico') }}" type="image/x-icon"/>
        @else
        <link rel="shortcut icon" href="{{ asset('img/favicon.ico') }}" type="image/x-icon"/>
        @endif
        @if(config('app.mode') === 'BRBA-SIGNUP')
        <script defer src="{{ asset('js/signup/app.js') }}" nonce="{{ csp_nonce() }}" ></script>
        @else
        <script defer src="{{ asset('js/app.js') }}" nonce="{{ csp_nonce() }}" ></script>
        @endif
    </head>
    <body>
        <x-old-browser-error />
        @if (inDegradedMode())
            <x-degraded />
        @endif
        <x-language />
        <x-header>
            @if(config('app.mode') === 'BRBA-SIGNUP')
                <x-signup-navigation />
            @else
                <x-navigation />
            @endif
        </x-header>

        @if(config('app.mode') !== 'BRBA-SIGNUP')
        <x-notification-warning />
        <x-general-notifications />
        <x-idle-warning />
        @endif
        <x-success-notification />

        <main id="main">
            {{ $slot }}
        </main>

        <x-footer />


        @if(config('app.mode') !== 'BRBA-SIGNUP')
        <input id="loggedInUserId" type="hidden" value="{{ auth()->user()->id }}">
        <input id="logoutTimeout" type="hidden" value="{{ config('frontend.idle_timeout') }}">
        <input id="logoutCountdown" type="hidden" value="{{ config('frontend.idle_countdown') }}">
        <input id="idleTimer" type="hidden" value="{{ config('frontend.idle_timer') }}">
        <input id="idlePolling" type="hidden" value="{{ config('frontend.idle_polling') }}">
        <input id="notificationsRoute" type="hidden" value="{{ route('notifications.poll') }}">
        <input id="logoutRoute" type="hidden" value="{{ route('logout') }}">
        @endif
    </body>
</html>
