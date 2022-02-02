<x-app-layout>
    <section class="form-view">
        <div>
            <h1>{{ __('Activate account') }}</h1>

            @if(Session::has('password'))
            <iframe srcdoc="<body
                @if(App::isProduction())
                onload='window.print()'
                @endif
                >{{ Session::get('password') }}</body>" class="hidden"></iframe>

            <div class="explanation" role="group" aria-label="{{__('explanation') }}">
                <span>{{__('Explanation') }}:</span>
                <p>{{ __('Printing failed?')}}</p>
                <x-button id="tempPasswordButton">
                    {{ __('Show temporary password')}}
                </x-button>
            </div>
            <span class="hidden" id="temp_pwd">
                <p>{{Session::get('password')}}</p>
            </span>
            @endif

            <form
                class="horizontal-view"
                method="POST"
                data-k6="update-form"
                action="{{ route(config('routes.users').'.update', $user) }}"
                autocomplete="off"
            >
                @method('put')

                @if(Session::has('fresh2fa'))
                <p class="explanation" role="group" aria-label="{{__('explanation') }}">
                    <span>{{__('Explanation') }}:</span>
                    {{-- TODO figure out why :name / $user->name replacement didn't work --}}
                    {{ __('Please have the user scan this QR code using their 2FA application and have them read the resulting code to you.') }}
                </p>
                <div>
                    <label>{{ __('QR code') }}</label>
                    <div class="qr-code" data-2fa-token="{{ decrypt($user->two_factor_secret) }}">
                        {!! $user->twoFactorQrCodeSvg() !!}
                    </div>
                    <div>
                    <button class="btn" id="show-totp-token">Toon token</button>
                        <span id="totp-token" class="hidden">
                            Token: {{ decrypt($user->two_factor_secret) }}
                        </span>
                    </div>
                </div>

                @else
                <p class="explanation">
                    {{ __('Please have the user read the authentication code provided by their authenticator application to you.') }}
                </p>
                @endif

                <div>
                    <label for="code" value="{{ __('Code') }}">{{ __('Code') }}</label>
                    <div>
                        <input
                            id="code"
                            name="code"
                            type="text"
                            inputmode="numeric"
                            pattern="[0-9]*"
                            required
                            autofocus
                            aria-describedby="code_error"
                        />
                        <x-input-error for="code" id="code_error" />
                    </div>
                </div>

                <x-button id="submitActivateAccount">{{ __('Activate') }}</x-button>
            </div>
        </div>
    </section>
</x-app-layout>
