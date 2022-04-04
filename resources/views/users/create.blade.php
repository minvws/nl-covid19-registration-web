<x-app-layout>
    <article>
        <div>
            <section class="form-view">
                <div>
                    <h1>{{ __('Register user') }}</h1>

                    <p>{{ __('Please enter the full name and email address of a new registrator.')}}</p>

                    <p>
                        {{ __('A registrator can register vaccinations.')}}
                        {{ __('Please ensure this person is standing next to you and has installed the authenticator app to scan the QR code.')}}
                        {{ __('You will not be able to use your own email address again here.')}}
                        @if (!empty(config('app.documentation_link')))
                            {{ __('If you want to read the instruction manual first, please click here')}}
                            <a href="{{ config('app.documentation_link') }}" target="_blank" rel="noreferrer">{{ config('app.documentation_link') }}</a>
                        @endif
                    </p>

                    <form
                        class="horizontal-view"
                        method="POST"
                        action="{{ route(config('routes.users').'.store') }}"
                        autocomplete="off"
                    >
                        @error('email')
                        <p class="error" id="email_error" role="group" aria-label="{{__('error') }}">
                            <span>{{__('Error') }}:</span> {{ $message }}
                        </p>

                        @if(App\Models\User::whereEmail(old('email'))->whereOnboarded(false)->exists())
                            <a href="{{ route(config('routes.users').'.edit', App\Models\User::whereEmail(old('email'))->whereOnboarded(false)->first()) }}">
                                {{__('Finish onboarding user') }}
                            </a>
                        @endif
                        @enderror

                        <fieldset>
                            <legend>{{__('Gebruikersinformatie') }}</legend>
                            <div>
                                <label for="email">{{ __('Email') }}</label>
                                <div>
                                    <input
                                        id="email"
                                        name="email"
                                        type="email"
                                        required
                                        autofocus
                                        aria-describedby="email_error"
                                    />
                                    {{-- Error is displayed above --}}
                                </div>
                            </div>

                            <div>
                                <label for="name">{{  __('Name') }}</label>
                                <div>
                                    <input
                                        id="name"
                                        name="name"
                                        type="text"
                                        required
                                        aria-describedby="name_error"
                                    />
                                    <x-input-error for="name" id="name_error"/>
                                </div>
                            </div>
                        </fieldset>

                        <x-button id="submitRegisterUser">{{ __('Register') }}</x-button>
                    </form>

                    @if(App\Models\User::whereEmail(old('email'))->whereOnboarded(true)->exists() && old('email') != Auth::User()->email)
                        <h2>{{ __('Manage existing user') }}</h2>
                        {{-- TODO fix actual regenerate action --}}
                        <form
                            class="horizontal-view"
                            method="POST"
                            action="{{ route(config('routes.users').'.regenerate', App\Models\User::whereEmail(old('email'))->whereOnboarded(true)->first()) }}"
                        >
                            <div>
                                <label for="email">{{ __('Email') }}</label>
                                <div>
                                    <input disabled id="email" name="email" type="email"
                                           value="{{ old('email') }}" required autocomplete="off"/>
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

                    <section class="filter">
                        <div>
                            <button @if(!request('active_users_filter'))aria-expanded="false"@endif>
                                {{ __('Show filters') }}
                            </button>
                        </div>
                        <form action="" method="post" class="horizontal-view">
                            <fieldset>
                                @csrf
                                <div>
                                    <label for="active_users_filter">{{__('Keyword')}}</label>
                                    <div>
                                        <input id="active_users_filter" name="active_users_filter" placeholder="{{__('Search by Email')}}" type="text" value="{{ request('active_users_filter') }}">
                                    </div>
                                </div>
                                <button type="submit">{{__("Filter")}}</button>
                            </fieldset>
                        </form>
                    </section>

                    @if(count($activeUsers))
                        <div class="horizontal-scroll" id="activeUsersTable">
                            <table>
                                <caption>{{ __('Active users') }}:</caption>
                                <thead>
                                    <tr>
                                        <th> @sortablelink('email', __('Email'))</th>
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
                                                    <x-button class="ro-icon ro-icon-on-off action-button submitDeactivateUser">{{ __('Deactivate') }}</x-button>
                                                </form>
                                            </td>
                                            <td>
                                                <form method="POST" action="{{ route(config('routes.users').'.reset-2fa', $user->id) }}">
                                                    <x-button class="ro-icon ro-icon-smartphone action-button">{{ __('Reset 2FA') }}</x-button>
                                                </form>
                                            </td>
                                            <td>
                                                <form method="POST" action="{{ route(config('routes.users').'.reset-pass', $user->id) }}">
                                                    <x-button class="ro-icon ro-icon-lock-closed action-button">{{ __('Reset password') }}</x-button>
                                                </form>
                                            </td>
                                            <td>
                                                <form method="POST" action="{{ route(config('routes.users').'.delete-session', $user->id) }}">
                                                    <x-button class="ro-icon ro-icon-close action-button">{{ __('Delete session') }}</x-button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="system-notification" role="group" aria-label="{{__('system message') }}">
                            {{ __('No active users found') }}
                        </p>
                </div>
            @endif
        </div>
        </section>

        <section class="form-view">
            <div>
                <h1>{{ __('Inactive users') }}</h1>

                <section class="filter">
                    <div>
                        <button @if(!request('inactive_users_filter'))aria-expanded="false"@endif>
                            {{ __('Show filters') }}
                        </button>
                    </div>
                    <form action="" method="post" class="horizontal-view">
                        <fieldset>
                            @csrf
                            <div>
                                <label for="inactive_users_filter">{{__('Keyword')}}</label>
                                <div>
                                    <input id="inactive_users_filter" name="inactive_users_filter" placeholder="{{__('Search by Email')}}" type="text" value="{{ request('inactive_users_filter') }}">
                                </div>
                            </div>
                            <button type="submit">{{__("Filter")}}</button>
                        </fieldset>
                    </form>
                </section>

                @if(count($inactiveUsers))
                    <div class="horizontal-scroll" id="inactiveUsersTable">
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
                                                <x-button class="ro-icon ro-icon-on-off action-button submitActivateUser">{{ __('Activate') }}</x-button>
                                            </form>
                                        </td>
                                        <td>
                                            <form method="POST" action="{{ route(config('routes.users').'.reset-2fa', $user->id) }}">
                                                <x-button class="ro-icon ro-icon-smartphone action-button">{{ __('Reset 2FA') }}</x-button>
                                            </form>
                                        </td>
                                        <td>
                                            <form method="POST" action="{{ route(config('routes.users').'.reset-pass', $user->id) }}">
                                                <x-button class="ro-icon ro-icon-lock-closed action-button">{{ __('Reset password') }}</x-button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="system-notification" role="group" aria-label="{{__('system message') }}">
                        {{ __('No inactive users found') }}
                    </p>
                @endif
            </div>
        </section>
        </div>
    </article>
</x-app-layout>
