<nav class="bg-ro-geel px-4 sm:flex justify-center items-center no-print" style="min-height: 70px">
    <div class="w-full max-w-6xl sm:flex">
        <div class="flex mx-auto">
            <div class="sm:block md:flex w-full md:w-auto text-left text-bold mt-5 md:mt-0 border-t-2 md:border-none">
            @auth
                @if(Auth::user()->password_updated_at !== null)
                    @if(config('app.mode') == 'ZKVI')
                    <x-nav-link href="{{ route(config('routes.dossier').'.create') }}" :active="request()->routeIs(config('routes.dossier').'.*')" class="mr-4 block md:inline-block">
                        {{ __('Dossier') }}
                    </x-nav-link>
                    @endif
                    <x-nav-link href="{{ route(config('routes.vaccinations').'.create') }}" :active="request()->routeIs(config('routes.vaccinations').'.*')" class="mr-4 block md:inline-block">
                        {{ __('Vaccinations') }}
                    </x-nav-link>
                    @if(Auth::user()->is_admin)
                    <x-nav-link href="{{ route(config('routes.users').'.create') }}" :active="request()->routeIs(config('routes.users').'.*')"  class="mr-4 block md:inline-block">
                        {{ __('Users') }}
                    </x-nav-link>
                    <x-nav-link href="{{ route('uzi-whitelist.create') }}" :active="request()->routeIs('uzi-whitelist.*')"  class="mr-4 block md:inline-block">
                        {{ __('UZI Whitelist') }}
                    </x-nav-link>
                    @endif
                    <x-nav-link href="{{ route('documents.index') }}" :active="request()->routeIs('documents.*')"  class="mr-4 block md:inline-block">
                        {{ __('Additional documentation') }}
                    </x-nav-link>
                    @if(Auth::user()->password_updated_at !== null && Auth::user()->two_factor_secret !== null)
                    <x-nav-link href="{{ route('profile.show') }}" :active="request()->routeIs('profile.*')" class="mr-4 block md:inline-block">
                        {{ __('Profile') }}
                    </x-nav-link>
                    @endif
                    <button {{ cypress("logout_btn") }} class="ro-nav-link" :active="false" id="logout">
                        {{ __('Logout') }}
                    </button>
                @endif
            @else
                <x-nav-link href="{{ route('login') }}" :active="0" class="mr-4">
                    {{ __('Login') }}
                </x-nav-link>
            @endauth
            </div>
            <div class="flex-1"></div>
        </div>
    </div>
</nav>
