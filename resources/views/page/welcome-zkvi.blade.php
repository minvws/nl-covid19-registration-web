<section>
    <div>
        <h1>{{ __('ZKVI-portal') }}</h1>
        <p>{!! __("ZKVI welcome page explanation") !!}</p>
    </div>
</section>

<section class="background-color-offset">
    <div>
        <h2 id="get_started">{{ __('Get started') }}</h2>
        <div class="column-2">
            <nav aria-labelledby="get_started">
                <ul>
                    @if(config('app.feat_dossier_create'))
                        <li>
                            <a href="{{ route('dossier.create') }}">{{ __('Create medical dossier') }}</a>
                        </li>
                        <li>
                            <a href="{{ route('vaccinations.dossier.create') }}">{{ __('Register vaccination') }}</a>
                        </li>
                    @endif
                    @if(config('app.feat_dossier_import'))
                        <li>
                            <a href="{{ route('dossier.import') }}">{{ __('Import dossiers') }}</a>
                        </li>
                    @endif
                    @if(auth()->user()->is_admin)
                        <li>
                            <a href="{{ route('users.create') }}">{{ __("User management") }}</a>
                        </li>
                    @endif
                </ul>
            </nav>
        </div>
    </div>
</section>

@include('components.section-related-websites')
