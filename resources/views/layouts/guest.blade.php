<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="robots" content="noindex,nofollow">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', '') }}</title>
        <link rel="preload" href="{{ asset('img/ro-logo.svg') }}" as="image">
        <link rel="preload" href="{{ asset('fonts/RO-SansWebText-Regular.woff2') }}" as="font" type="font/woff2" crossorigin>
        <link rel="preload" href="{{ asset('fonts/RO-SansWebText-Bold.woff2') }}" as="font" type="font/woff2" crossorigin>
        <link rel="stylesheet" href="{{ asset('css/app.css') }}">
        @if(config('app.mode') == 'ZKVI')
        <link rel="shortcut icon" href="{{ asset('img/favicon-zkvi.ico') }}" type="image/x-icon"/>
        @else
        <link rel="shortcut icon" href="{{ asset('img/favicon.ico') }}" type="image/x-icon"/>
        @endif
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
