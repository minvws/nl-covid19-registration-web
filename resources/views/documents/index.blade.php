<x-app-layout>
    <section>
        <div>
            <h1>{{ __('Documentation') }}</h1>
            <p>{{ __('Additional information, frequently asked questions and an overview of the documentation.')}}</p>

            @if (!empty(config('app.documentation_link')))
            <p class="explanation" role="group" aria-label="{{__('explanation') }}">
                <span>{{__('Explanation') }}:</span>
                {{ __('If you want to read the instruction manual first, please click here')}}
                <a href="{{ config('app.documentation_link') }}" target="_blank" rel="noreferrer">{{ config('app.documentation_link') }}</a>
            </p>
            @endif

            <div class="column-2">
                <div>
                    <h2 id="application">{{ __('Application') }}</h2>
                    <nav aria-labelledby="application">
                        <ul>
                            @if (!empty(config('app.documentation_link')))
                            <li><a href="#manual">{{ __('Manuals') }}</a></li>
                            @endif
                            <li><a href="#csv-import">{{ __('CSV Import') }} </a></li>
                        </ul>
                    </nav>
                </div>

                <div>
                    <h2 id="other">{{ __('Other subjects') }}</h2>
                    <nav aria-labelledby="other">
                        <ul>
                            <li><a href="#invitation-kits-90+">{{ __('Invitation kits 90+') }}</a></li>
                        </ul>
                    </nav>
                </div>
            </div>

            <p>{{ __('Unanswered question? You can contact the helpdesk directly:') }} <a href="mailto:{{ config('app.support_email') }}">{{ config('app.support_email') }}</a></p>

        </div>
    </section>
    @if (!empty(config('app.documentation_link')))
    <article id="manual">
        <div>
            <h2>{{ __('Manuals') }}</h2>
            <p>{{ __('See the full overview of available manuals on:') }} <a href="{{ config('app.documentation_link') }}" target="_blank" rel="noreferrer">{{ config('app.documentation_link') }}</a>.</p>
        </div>
    </article>
    @endif

    <article id="csv-import" class="background-color-offset">
        <div>
            <h2>{{ __('CSV Import') }}</h2>
            <p>{{ __('If you register vaccinations in your own system, you can enter them in a single operation with the CSV upload option. Your file must conform to the specifications in the user guide.') }}</p>
            @if (!empty(config('app.documentation_link')))
            <p>{{ __('For additional information you can refer to the manual or the example csv file:') }}</p>
            @else
            <p>{{ __('For additional information you can refer to the example csv file:') }}</p>
            @endif
            <ul>
                @if (!empty(config('app.documentation_link')))
                <li><a href="{{config('app.documentation_link')}}" target="_blank" rel="noreferrer">{{ __('Read manual (page 6: Import csv') }}</a></li>
                @endif
                <li><a href="/examples/voorbeeld.csv">{{ __('Download the example csv file') }}</a></li>
            </ul>
        </div>
    </article>

    <article id="invitation-kits-90+">
        <div>
            <h2>{{ __('Invitation kits 90+') }}</h2>
            <p>{{ __('Additional information for general practices on the invitation process of the 90+') }}</p>

            <ul>
                <li>{{ __('Every general practice within The Netherlands receives 20 invitation kits 90+ on saturday the 23rd of January (or tuesday the 26th of January) 2021.') }}</li>

                <li>{{ __('If you like to invite additional elderly with good mobility to come to a GGD vaccination location for a covid-19 vaccination you can print this pdf:') }}</li>
                @auth
                    @foreach(\App\Http\Controllers\AssetController::$PDF as $pdf)
                        <li><a href="{{ route('pdf', $pdf) }}" target="_blank">{{ $pdf }}</a></li>
                    @endforeach
                @endauth
            </ul>

            <p class="warning" role="group" aria-label="{{__('warning') }}"><span>{{__('Warning') }}:</span> {{ __('This invitation is not for elderly with mobility issues who need to be vaccinated at home. Neither is it for people who live in health care institutions.') }}</p>
        </div>
    </article>
</x-app-layout>
