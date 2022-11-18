@if(Auth::check() && Auth::user()->password_updated_at !== null)
    <section>
        <div>
            <nav
                data-open-label="{{ __('Menu') }}"
                data-close-label="{{ __('Close menu') }}"
                data-media="(min-width: 68rem)"
                aria-label="{{__('Breadcrumbs') }}">
                <ul>
                    <x-nav-item href="{{ route('home') }}" :active="request()->routeIs('home')">
                        {{ config('app.mode') }}
                    </x-nav-item>
                    @if(config('app.feat_dossier_create'))
                    <x-nav-item href="{{ route('dossier.create') }}" :active="request()->routeIs('dossier.*')">
                        {{ __('Dossier') }}
                    </x-nav-item>
                    <x-nav-item href="{{ route('vaccinations.dossier.create') }}" :active="request()->routeIs('vaccinations.dossier.*')">
                        {{ __('Vaccinations') }}
                    </x-nav-item>
                    @endif
                    @if(config('app.feat_vaccination_create'))
                    <x-nav-item href="{{ route('vaccinations.create') }}" :active="request()->routeIs('vaccinations.create') || request()->routeIs('vaccinations.import')">
                        {{ __('Vaccinations') }}
                    </x-nav-item>
                    @endif
                    @if(Auth::user()->is_admin)
                    <x-nav-item href="{{ route('users.create') }}" :active="request()->routeIs('users.*')">
                        {{ __('Users') }}
                    </x-nav-item>
                    @if(config('app.mode') === 'BRBA')
                    <x-nav-item href="{{ route('uzi-whitelist.create') }}" :active="request()->routeIs('uzi-whitelist.*')">
                        {{ __('UZI Whitelist') }}
                    </x-nav-item>
                    @endif
                    @endif
                    @if(Auth::user()->canCreateNotifications())
                    <x-nav-item href="{{ route('general-notifications.create') }}" :active="request()->routeIs('general-notifications.*')">
                        {{ __('General Notifications') }}
                    </x-nav-item>
                    @endif
                    @if(Auth::user()->is_auditor && config('app.mode') === 'ZKVI')
                        <x-nav-item href="{{ route('audit-trail-request.index') }}" :active="request()->routeIs('audit-trail-request.*')">
                            {{ __('Request logdata') }}
                        </x-nav-item>
                        @if(config('app.feat_inspection_requests'))
                            <x-nav-item href="{{ route('inspection-requests.index') }}" :active="request()->routeIs('inspection-requests.*')">
                                    {{ __('Inspection requests') }}
                            </x-nav-item>
                        @endif
                    @endif
                    @if(config('app.mode') === 'BRBA')
                    <x-nav-item href="{{ route('documents.index') }}" :active="request()->routeIs('documents.*')">
                        {{ __('Additional documentation') }}
                    </x-nav-item>
                    @endif
                    @if(Auth::user()->canChangePassword() && Auth::user()->password_updated_at !== null && Auth::user()->two_factor_secret !== null)
                    <x-nav-item href="{{ route('profile.show') }}" :active="request()->routeIs('profile.*')">
                        {{ __('Profile') }}
                    </x-nav-item>
                    @endif
                </ul>
            </nav>
            <div class="logout">
                <button id="logout">
                    {{ __('Logout') }}
                </button>
            </div>
        </div>
    </section>
@else
    <nav class="no-print">
        <div>
            <ul>
                <x-nav-item href="{{ route('login') }}" :active="false">
                    {{ __('Login') }}
                </x-nav-item>
            </ul>
        </div>
    </nav>
@endif
