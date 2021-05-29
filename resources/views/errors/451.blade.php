<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="robots" content="noindex,nofollow">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', '') }}</title>
        <link rel="stylesheet" href="{{ url('css/app.css') }}">
        @if(config('app.mode') == 'ZKVI')
        <link rel="shortcut icon" href="/img/favicon-zkvi.ico" type="image/x-icon"/>
        @else
        <link rel="shortcut icon" href="/img/favicon.ico" type="image/x-icon"/>
        @endif
    </head>
    <body>
        <x-header />
        <main id="main">
            <section class="auth">
                <div>
                    <h1>{{ config('app.name', 'BRBA') }} {{ __('is temporarily unavailable') }}</h1>
                    <p>{{ __('If you have specific questions, please contact') }} <a href="mailto:{{ config('app.support_email') }}">{{ config('app.support_email') }}</a></p>
                </div>
            </section>
        </main>
    </body>
</html>
