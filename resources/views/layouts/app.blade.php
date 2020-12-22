<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
{{--        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap">--}}

        <!-- Styles -->
        <link rel="stylesheet" href="{{ mix('css/app.css') }}">

        @livewireStyles

        <!-- Scripts -->
        <script src="{{ mix('js/app.js') }}" defer></script>
    </head>
    <body class="font-sans antialiased">
        <div id="notificationWarning" class="{{ Auth::user()->hasUnreadNotifications() ? '' : 'hidden ' }}absolute w-full mt-0 bg-orange-400 border-t-4 border-teal-500 rounded-b text-teal-900 px-4 py-3 shadow-md my-3">
            <div class="flex">
                <div>
                    <p class="text-sm">
                        {{ __('There is an unread notification for you') }}
                        <a
                            class="inline-flex items-center ml-2 px-2 py-1 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:shadow-outline-gray disabled:opacity-25 transition ease-in-out duration-150"
                            href="{{route(config('routes.notifications').'.index') }}"
                        >
                            {{ __('Read notifications') }}
                        </a>
                    </p>
                </div>
            </div>
        </div>
        @if (session()->has('success'))
        <div
            class="absolute w-full mt-0 bg-green-100 border-t-4 border-teal-500 rounded-b text-teal-900 px-4 py-3 shadow-md my-3"
            role="alert"
            x-data="{ show: true }"
            x-show="show"
            x-init="setTimeout(() => show = false, 3000)"
        >
            <div class="flex">
                <div>
                    <p class="text-sm">{{ session('success') }}</p>
                </div>
            </div>
        </div>
        @endif
        <div id="idleWarning" class="hidden">
            <div class="absolute w-full mt-0 bg-orange-400 border-t-4 border-teal-500 rounded-b text-teal-900 px-4 py-3 shadow-md my-3">
                <div class="flex">
                    {{ __('You have been idle for :seconds seconds, you will be logged out.', ['seconds' => config('frontend.idle_timeout')]) }}
                </div>
                <div class="flex mt-2">
                    <progress class="w-full" value="0" max="{{ config('frontend.idle_countdown') }}" id="progressBar"></progress>
                </div>
                <div class="flex mt-2">
                    <button onclick="resetLogoutTimeout()" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:shadow-outline-gray disabled:opacity-25 transition ease-in-out duration-150">
                            {{ __('Cancel logout') }}
                    </button>
                </div>
            </div>
        </div>
        <input id="logoutTimeout" type="hidden" value="{{ config('frontend.idle_timeout') }}">
        <input id="logoutCountdown" type="hidden" value="{{ config('frontend.idle_countdown') }}">
        <input id="idleTimer" type="hidden" value="{{ config('frontend.idle_timer') }}">
        <input id="idlePolling" type="hidden" value="{{ config('frontend.idle_polling') }}">
        <div class="min-h-screen bg-gray-100">
            @livewire('navigation-dropdown')

            <!-- Page Heading -->
            <header class="bg-white shadow">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>

        @stack('modals')

        @livewireScripts
    </body>
</html>
