<article>
    <section>
        <div>
            <h1>{{ __('ZKVI-portal') }}</h1>
            <p>{!! __("ZKVI welcome page explanation") !!}</p>
        </div>
    </section>
</article>

<section class="bg-color-offset">
    <div>
        <h1>{{ __('Get started') }}</h1>
        <div class="column-2">
            <nav aria-label="{{ __('Get started') }} {{ __('Vaccinations') }}">
                <ul>
                    @if(config('app.mode') == 'ZKVI' && config('app.feat_dossier_create'))
                        <li>
                            <a href="{{ route(config('routes.dossier').'.create') }}">{{ __('Create medical dossier') }}</a>
                        </li>
                    @endif
                    @if(config('app.feat_vaccination_create'))
                        <li>
                            <a href="{{ route(config('routes.vaccinations').'.create') }}">{{ __('Register vaccination') }}</a>
                        </li>
                    @endif
                </ul>
            </nav>
            @if(auth()->user()->is_admin)
                <nav aria-label="{{ __('Get started') }} {{ __("User management") }}">
                    <ul>
                        <li><a href="{{ route(config('routes.users').'.create') }}">{{ __("User management") }}</a></li>
                    </ul>
                </nav>
            @endif
        </div>
    </div>
</section>

<section>
    <div>
        <h1>{{ __('Related websites')}}</h1>
        <div>
            <nav aria-label="{{ __('Related websites') }}">
                <ul>
                    <li><a href="https://coronacheck.nl/" rel="external">CoronaCheck.nl</a></li>
                    <li><a href="https://wijsopreis.nl/" rel="external">WijsOpReis.nl</a></li>
                </ul>
            </nav>
        </div>
    </div>
</section>
