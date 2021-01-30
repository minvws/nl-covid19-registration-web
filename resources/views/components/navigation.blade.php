<nav x-data="{ open: false }" class="bg-ro-geel px-4 sm:flex justify-center items-center" style="min-height: 70px">
    <div class="w-full max-w-4xl sm:flex">
        <div class="flex-grow flex">
            <!-- The always-visible part of the nav -->
            <div class="flex-grow flex flex-wrap w-full sm:w-auto">
                @if(Auth::user()->password_updated_at !== null)
                    <x-nav-link href="{{ route(config('routes.vaccinations').'.create') }}" :active="request()->routeIs(config('routes.vaccinations').'.*')" class="mr-4">
                        {{ __('Vaccinations') }}
                    </x-nav-link>
                    @if(Auth::user()->is_admin)
                    <x-nav-link href="{{ route(config('routes.users').'.create') }}" :active="request()->routeIs(config('routes.users').'.*')" class="mr-4">
                        {{ __('Users') }}
                    </x-nav-link>
                    <x-nav-link href="{{ route('uzi-whitelist.create') }}" :active="request()->routeIs('uzi-whitelist.*')" class="mr-4">
                        {{ __('UZI Whitelist') }}
                    </x-nav-link>
                    @endif
                    <x-nav-link href="{{ route('documents.index') }}" :active="request()->routeIs('documents.*')" class="mr-4">
                        {{ __('Additional documentation') }}
                    </x-nav-link>
                @endif
            </div>

            <!-- Hamburger menu toggle -->
            <button @click="open = !open" tabindex="1" class="sm:hidden inline-flex items-center justify-center">
                <span class="sr-only">Menu</span>
                <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24" aria-hidden>
                    <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- The part of the nav that's in the hamburger menu on mobile -->
        <div :class="{'flex flex-col': open, 'hidden sm:flex sm:flex-row': !open}" class="border-t sm:border-t-0 border-ro-grijs-7">
            @if(Auth::user()->password_updated_at !== null && Auth::user()->two_factor_secret !== null)
            <x-nav-link href="{{ route('profile.show') }}" :active="request()->routeIs('profile.*')" class="mr-4">
                {{ __('Profile') }}
            </x-nav-link>
            @endif

            <x-nav-link href="#" :active="false"
                onclick="event.preventDefault(); window.logout();">
                {{ __('Logout') }}
            </x-nav-link>
        </div>
    </div>
</nav>
