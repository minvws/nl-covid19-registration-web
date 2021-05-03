<x-app-layout>
    <section class="form-view">
        <div>
            <h1>{{ __('Register user') }}</h1>

            <p>
                {{ __('Please enter the full name and email address of a new registrator.')}}
            </p>
            <p>
                {{ __('A registrator can register vaccinations.')}}
                {{ __('Please ensure this person is standing next to you and has installed the authenticator app to scan the QR code.')}}
                {{ __('You will not be able to use your own email address again here.')}}
                {{ __('If you want to read the instruction manual first, please click here')}} <a href="{{ config('app.documentation_link') }}" target="_blank" rel="noreferrer">{{ config('app.documentation_link') }}</a>
            </p>

            <form method="POST" action="{{ route(config('routes.users').'.store') }}" autocomplete="off">
                @csrf

                @error('email')
                <p class="error">{{ $message }}</p>
                @if(App\Models\User::whereEmail(old('email'))->whereOnboarded(false)->exists())
                <a class="underline block mt-2" href="{{ route(config('routes.users').'.edit', App\Models\User::whereEmail(old('email'))->whereOnboarded(false)->first()) }}">{{__('Finish onboarding user') }}</a>
                @endif
                @enderror

                <div>
                    <label for="name">{{  __('Name') }}</label>
                    <div>
                    <input id="name" name="name" type="text" :value="old('name')"
                        required autofocus autocomplete="off" />
                        @error('name') <p class="error">{{ $message }}</p>@enderror
                        <p class="error hidden"></p>
                    </div>
                </div>

                <div>
                    <label for="email">{{ __('Email') }}</label>
                    <div>
                        <input id="email" name="email" type="email" :value="old('email')"
                            required autocomplete="off" />
                        <p class="error hidden"></p>
                    </div>
                </div>

                <x-button cypress-tag="register_btn">{{ __('Register') }}</x-button>
            </form>

            @if(App\Models\User::whereEmail(old('email'))->whereOnboarded(true)->exists())
            <h2>{{ __('Manage existing user') }}</h2>
            {{-- TODO fix actual regenerate action --}}
            <form method="POST" action="{{ route(config('routes.users').'.regenerate', App\Models\User::whereEmail(old('email'))->whereOnboarded(true)->first()) }}">
                @csrf
                <div>
                    <label for="email">{{ __('Email') }}</label>
                    <div>
                        <input disabled id="email" name="email" type="email"
                            value="{{ old('email') }}" required autocomplete="off" />
                        <p class="error hidden"></p>
                    </div>
                </div>
                <button>{{ __('Regenerate password') }}</button>
            </form>
            @endif
        </div>
    </section>

    <section class="form-view">
        <div>
            <h1>{{ __('Active users') }}</h1>
            @if(count($activeUsers))
            <div class="horizontal-scroll">
                <table>
                    <caption>{{ __('Active users') }}:</caption>
                    <thead>
                        <tr>
                            <th>{{ __('Email') }}</th>
                            <th>{{ __('Deactivate') }}</th>
                            <th>{{ __('Reset 2FA') }}</th>
                            <th>{{ __('Reset password') }}</th>
                            <th>{{ __('Delete session') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($activeUsers as $user)
                        <tr>
                            <td>{{ $user->email }}</td>
                            <td>
                                <form method="POST" action="{{ route(config('routes.users').'.toggle-active', $user->id) }}">
                                    @csrf
                                    <x-button class="ro-icon ro-icon-on-off action-button">{{ __('Deactivate') }}</x-button>
                                </form>
                            </td>
                            <td>
                                <form method="POST" action="{{ route(config('routes.users').'.reset-2fa', $user->id) }}">
                                    @csrf
                                    <x-button class="ro-icon ro-icon-smartphone action-button">{{ __('Reset 2FA') }}</x-button>
                                </form>
                            </td>
                            <td>
                                <form method="POST" action="{{ route(config('routes.users').'.reset-pass', $user->id) }}">
                                    @csrf
                                    <x-button class="ro-icon ro-icon-lock-closed action-button">{{ __('Reset password') }}</x-button>
                                </form>
                            </td>
                            <td>
                                <form method="POST" action="{{ route(config('routes.users').'.delete-session', $user->id) }}">
                                    @csrf
                                    <x-button class="ro-icon ro-icon-close action-button">{{ __('Delete session') }}</x-button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="bg-color-offset p-8 my-8">
                <p>{{ __('No active users found') }}</p>
            </div>
            @endif
        </div>
    </section>

    <section class="form-view">
        <div>
            <h1>{{ __('Inactive users') }}</h1>
            @if(count($inactiveUsers))
            <div class="horizontal-scroll">
                <table>
                    <caption>{{ __('Inactive users') }}:</caption>
                    <thead>
                        <tr>
                            <th>{{ __('Email') }}</th>
                            <th>{{ __('Activate') }}</th>
                            <th>{{ __('Reset 2FA') }}</th>
                            <th>{{ __('Reset password') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($inactiveUsers as $user)
                        <tr>
                            <td>{{ $user->email }}</td>
                            <td>
                                <form method="POST" action="{{ route(config('routes.users').'.toggle-active', $user->id) }}">
                                    @csrf
                                    <x-button class="ro-icon ro-icon-on-off action-button">{{ __('Activate') }}</x-button>
                                </form>
                            </td>
                            <td>
                                <form method="POST" action="{{ route(config('routes.users').'.reset-2fa', $user->id) }}">
                                    @csrf
                                    <x-button class="ro-icon ro-icon-smartphone action-button">{{ __('Reset 2FA') }}</x-button>
                                </form>
                            </td>
                            <td>
                                <form method="POST" action="{{ route(config('routes.users').'.reset-pass', $user->id) }}">
                                    @csrf
                                    <x-button class="ro-icon ro-icon-lock-closed action-button">{{ __('Reset password') }}</x-button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="bg-color-offset p-8 my-8">
                <p>{{ __('No inactive users found') }}</p>
            </div>
            @endif
        </div>
    </section>
</x-app-layout>
