<x-app-layout>
    <div class="flex-grow flex flex-col items-center px-4 pb-4 sm:pb-8">
        <div class="w-full sm:max-w-2xl">
            <h1 class="mb-4">
                {{ __('Activate account') }}
            </h1>

            @if(Session::has('password'))
            <iframe srcdoc="<body
                @if(env('APP_ENV') == 'prod')
                onload='window.print()'
                @endif
                >{{ Session::get('password') }}</body>" style="display: none"></iframe>
            <div class="flex items-center justify-between mt-4 mb-4 bg-ro-grijs-1 px-4 sm:px-8">
                <span class="py-4 sm:py-8">
                    {{ __('Printing failed?')}}
                </span>
                <x-button cypress-tag="showpwd_btn" id="tempPasswordButton" onclick="window.showTemporaryPassword();" class="ro-button ml-4 mt-4 sm:mt-8">
                    {{ __('Show temporary password')}}
                </x-button>
            </div>
            <span class="flex justify-center mb-4 bg-ro-hemelblauw-tint2 px-4 py-4 hidden" id="temp_pwd">
                <p>{{Session::get('password')}}</p>
            </span>
            @endif

            <form method="POST" data-k6="update-form" action="{{ route(config('routes.users').'.update', $user) }}" autocomplete="off">
                @method('put')
                @csrf

                <div class="ro-content-panel">
                    @if(Session::has('fresh2fa'))
                    <p>
                        {{-- TODO figure out why :name / $user->name replacement didn't work --}}
                        {{ __('Please have the user scan this QR code using their 2FA application and have them read the resulting code to you.') }}
                    </p>
                    <div class="py-4 md:py-8 flex justify-center" {{ cypress("2fa") }} data-2fa-token="{{ decrypt($user->two_factor_secret) }}">
                        {!! $user->twoFactorQrCodeSvg() !!}
                    </div>
                    @else
                    <p>
                        {{ __('Please have the user read the authentication code provided by their authenticator application to you.') }}
                    </p>
                    @endif

                    <div class="ro-form-field mt-4">
                        <x-label for="code" value="{{ __('Code') }}" />
                        <x-input id="code" type="text" inputmode="numeric" pattern="[0-9]*" name="code" required autofocus autocomplete="off" />
                        @error('code') <span class="text-red-500 hide-6000">{{ $message }}</span>@enderror
                    </div>

                    <div class="flex items-center justify-end mt-4">
                        <x-button cypress-tag="activate_btn" class="ml-4">
                            {{ __('Activate') }}
                        </x-button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
