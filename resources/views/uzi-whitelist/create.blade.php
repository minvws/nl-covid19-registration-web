<x-app-layout>
    <section class="form-view">
        <div>
            <h1>{{ __('UZI Whitelist') }}</h1>
            <p>{{ __('Please enter the full name and UZI-number of a new registrator.')}}</p>
            <p>{{ __('A registrator can register vaccinations.')}}</p>

            <form method="POST" action="{{ route('uzi-whitelist.store') }}" autocomplete="off">
                @csrf
                <div>
                    <label for="name">{{  __('Name') }}</label>
                    <input id="name" name="name" type="text" :value="old('name')"
                             required autofocus autocomplete="off" />
                    @error('lot_number') <p class="error">{{ $message }}</p>@enderror
                    <p class="error hidden"></p>
                </div>

                <div>
                    <label for="email">{{ __('UZI-number') }}</label>
                    <input id="uzi_number" name="uzi_number" type="text" :value="old('uzi_number')"
                             required autocomplete="off" />
                    @error('uzi_number')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <x-button>{{ __('Register') }}</x-button>
            </form>
        </div>
    </section>

    <section class="form-view">
        <div>
            <h1>{{ __('Active UZI users') }}</h1>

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
                    <div class="bg-color-offset p-8 my-8">
                        <p>{{ __('No active users found') }}</p>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <section class="form-view">
        <div>
            <h1>{{ __('Disabled UZI users') }}</h1>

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
                    <div class="bg-color-offset p-8 my-8">
                        <p>{{ __('No inactive users found') }}</p>
                    </div>
                @endif
            </div>
        </div>
    </section>
</x-app-layout>
