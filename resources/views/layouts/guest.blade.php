<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="robots" content="noindex,nofollow">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'BRBA') }}</title>
        <link rel="preload" media="screen and (max-width: 767px)" href="/img/ro-logo-mobile.svg" as="image">
        <link rel="preload" media="screen and (min-width: 768px)" href="/img/ro-logo.svg" as="image">
        <link rel="preload" href="/fonts/RO-SansWebText-Regular.woff2" as="font" type="font/woff2" crossorigin>
        <link rel="preload" href="/fonts/RO-SansWebText-Bold.woff2" as="font" type="font/woff2" crossorigin>
        <link rel="stylesheet" href="{{ url('css/app.css') }}">
        <link rel="shortcut icon" href="/img/favicon.ico" type="image/x-icon"/>        
        <script src="./js/guest-app.js" defer></script>
    </head>
    <body class="bg-wit text-zwart font-sans antialiased min-h-screen flex flex-col">
        <x-old-browser-error />
        <x-header />
        <x-language />
        <x-skip-to-content />
        <main id="main" class="flex-grow flex flex-col">
            {{ $slot }}
        </main>
        <x-footer />
    </body>
</html>
