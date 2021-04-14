<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'BRBA') }}</title>
        <link rel="preload" media="screen and (max-width: 767px)" href="/img/ro-logo-mobile.svg" as="image">
        <link rel="preload" media="screen and (min-width: 768px)" href="/img/ro-logo.svg" as="image">
        <link rel="preload" href="/fonts/RO-SansWebText-Regular.woff2" as="font" type="font/woff2" crossorigin>
        <link rel="preload" href="/fonts/RO-SansWebText-Bold.woff2" as="font" type="font/woff2" crossorigin>
        <link rel="preload" href="/fonts/ro-icons-2.1.woff2" as="font" type="font/woff2" crossorigin>
        <link rel="stylesheet" href="{{ url('css/app.css') }}">
        <link rel="stylesheet" type="text/css" media="print" href="{{ url('css/print.css') }}">
        <link rel="shortcut icon" href="/img/favicon.ico" type="image/x-icon"/>
        <script src="{{ url('js/app.js') }}" defer></script>
    </head>
    <body class="bg-wit text-zwart font-sans antialiased min-h-screen flex flex-col">
        <x-header />
        <x-old-browser-error />
        <x-skip-to-content />
        <x-language />
        <x-navigation />
        <x-notification-warning />
        <x-success-notification />
        <x-idle-warning />

        <main id="main" class="flex-grow flex flex-col mt-4 sm:mt-8">
            {{ $slot }}
        </main>

        <x-footer />

        <input id="logoutTimeout" type="hidden" value="{{ config('frontend.idle_timeout') }}">
        <input id="logoutCountdown" type="hidden" value="{{ config('frontend.idle_countdown') }}">
        <input id="idleTimer" type="hidden" value="{{ config('frontend.idle_timer') }}">
        <input id="idlePolling" type="hidden" value="{{ config('frontend.idle_polling') }}">
        <input id="notificationsRoute" type="hidden" value="{{ route('notifications.poll') }}">
        <input id="logoutRoute" type="hidden" value="{{ route('logout') }}">
    </body>
</html>
