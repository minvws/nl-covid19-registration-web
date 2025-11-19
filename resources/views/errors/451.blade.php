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
        <link rel="stylesheet" href="{{ url('css/app.css') }}">
    </head>
    <body>
        <x-header />
        <main id="main">
            <section class="layout-authentication">
                <div>
                    <h1>{{ config('app.name', 'BRBA') }} {{ __('is temporarily unavailable') }}</h1>
                    <p>{{ __('If you have specific questions, please contact') }} <a href="mailto:{{ config('app.support_email') }}">{{ config('app.support_email') }}</a></p>
                </div>
            </section>
        </main>
    </body>
</html>
