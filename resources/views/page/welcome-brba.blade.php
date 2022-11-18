<article>
    <section>
        <div>
            <h1>{{ __('BRBA-portal') }}</h1>
            <p>{!! __("BRBA welcome page explanation") !!}</p>
        </div>
    </section>
</article>

<section class="bg-color-offset">
    <div>
        <h1>{{ __('Get started') }}</h1>
        <div class="column-2">
            <nav aria-label="{{ __('Get started') }} {{ __('Vaccinations') }}">
                <ul>
                    @if(config('app.feat_vaccination_create'))
                        <li>
                            <a href="{{ route('vaccinations.create') }}">{{ __('Register vaccination') }}</a>
                        </li>
                    @endif
                    @if(config('app.feat_vaccination_import'))
                    <li>
                        <a href="{{ route('vaccinations.import') }}">{{ __('Import vaccinations') }}</a>
                    </li>
                    @endif
                </ul>
            </nav>
            @if(auth()->user()->is_admin)
                <nav aria-label="{{ __('Get started') }} {{ __("User management") }}">
                    <ul>
                        <li><a href="{{ route('users.create') }}">{{ __("User management") }}</a></li>
                    </ul>
                </nav>
            @endif
        </div>
    </div>
</section>

@include('components.section-related-websites')
