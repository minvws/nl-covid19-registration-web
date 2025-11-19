<x-app-layout>
    <section class="layout-form">
        <div>
            <h1>{{ __('UZI Whitelist') }}</h1>

            <h2>{{ __('Register user') }}</h2>
            <p>{{ __('Please enter the full name and UZI-number of a new registrator.')}}</p>
            <p>{{ __('A registrator can register vaccinations.')}}</p>

            <form
                class="horizontal-view"
                method="POST"
                action="{{ route('uzi-whitelist.store') }}"
                autocomplete="off"
            >
                @csrf
                <fieldset>
                    <legend>{{__('User information') }}</legend>
                    <div class="required">
                        <label for="name">{{  __('Name') }}</label>
                        <div>
                            <x-required />
                            <input
                                id="name"
                                name="name"
                                type="text"
                                required
                                autofocus
                                aria-describedby="name_error"
                            />
                            <x-input-error for="name" id="name_error" />
                        </div>
                    </div>

                    <div class="required">
                        <label for="uzi_number">{{ __('UZI-number') }}</label>
                        <div>
                            <x-required />
                            <input
                                id="uzi_number"
                                name="uzi_number"
                                type="text"
                                minlength="8"
                                maxlength="8"
                                required
                                aria-describedby="uzi_number_error"
                            />
                            <x-input-error for="uzi_number" id="uzi_number_error" />
                        </div>
                    </div>
                </fieldset>

                <x-button>{{ __('Register') }}</x-button>
            </form>

            <h2>{{ __('Active UZI users') }}</h2>

            <div>
                @if(count($activeUsers))
                <div class="horizontal-scroll">
                    <table>
                        @foreach($activeUsers as $uziWhitelist)
                            <tr>
                                <td>{{ $uziWhitelist->name }}</td>
                                <td>
                                    <form method="POST" action="{{ route('uzi-whitelist.toggle-active', $uziWhitelist->id) }}">
                                        @csrf
                                        <x-button>{{ __('Deactivate') }}</x-button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </table>
                </div>

                @else
                    <p class="system-notification" role="group" aria-label="{{__('system message') }}">
                        {{ __('No active users found') }}
                    </p>
                @endif
            </div>

            <h2>{{ __('Disabled UZI users') }}</h2>

            <div>
                @if(count($inactiveUsers))
                    <div class="horizontal-scroll">
                        <table>
                            @foreach($inactiveUsers as $uziWhitelist)
                                <tr>
                                    <td>{{ $uziWhitelist->name }}</td>
                                    <td>
                                        <form method="POST" action="{{ route('uzi-whitelist.toggle-active', $uziWhitelist->id) }}">
                                            @csrf
                                            <x-button>{{ __('Activate') }}</x-button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </table>
                    </div>
                @else
                    <p class="system-notification" role="group" aria-label="{{__('system message') }}">
                        {{ __('No inactive users found') }}
                    </p>
                @endif
            </div>
        </div>
    </section>
</x-app-layout>
