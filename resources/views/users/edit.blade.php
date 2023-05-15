<x-app-layout>
    <section class="form-view">
        <div>
            <h1>{{ __('Activate account') }}</h1>

            @if(Session::has('password'))
            <iframe class="hidden" srcDoc="
                <body>
                    <script nonce='{{ csp_nonce() }}'>
                        window.addEventListener('load',function(){window.print();});
                    </script>
                    {{ Session::get('password') }}

                    {{ $user->twoFactorQrCodeSvg() }}
                </body>">
            </iframe>

            <div class="explanation" role="group" aria-label="{{__('explanation') }}">
                <span>{{__('Explanation') }}:</span>
                <p>{{ __('Printing failed?')}}</p>
                <x-button id="tempPasswordButton">
                    {{ __('Show temporary password')}}
                </x-button>
            </div>
            <span class="hidden" id="temp_pwd">{{Session::get('password')}}</span>
            @endif

            @if(Session::has('fresh2fa'))
            <form>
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
            </form>
            @endif
        </div>
    </section>
</x-app-layout>
