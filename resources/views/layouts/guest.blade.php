<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="robots" content="noindex,nofollow">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', '') }}</title>
        @if(config('app.rijkshuisstijl'))
        <link rel="shortcut icon" href="{{ asset('theme/favicon.ico') }}" type="image/x-icon"/>
        <link rel="stylesheet" href="{{ asset('css/theme-rijkshuisstijl.css') }}">
        @else
        <link rel="shortcut icon" href="{{ asset('img/favicon.ico') }}" type="image/x-icon"/>
        <link rel="stylesheet" href="{{ asset('css/theme.css') }}">
        @endif
        <link rel="stylesheet" href="{{ asset('css/app.css') }}">
        <script defer src="{{ asset('js/guest/app.js') }}" nonce="{{ csp_nonce() }}"></script>
    </head>
    <body>
        <x-old-browser-error />
        @if (inDegradedMode())
            <x-degraded />
        @endif
        <x-language />
        <x-header />
        <x-success-notification />
        <main id="main">
            {{ $slot }}
        </main>
        <x-footer />
    </body>
</html>
