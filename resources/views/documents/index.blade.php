<x-app-layout>
    <article>
        <div>
            <h1 class="flex-auto">{{ __('Additional documentation') }}</h1>

            <p>
                {{ __('If you want to read the instruction manual first, please click here')}} 
                <a href="{{ config('app.documentation_link') }}" target="_blank" rel="noreferrer">{{ config('app.documentation_link') }}</a>
            </p>

            <h2>Uitnodigingssets 90+</h2>

            <p>Iedere huisartspraktijk in Nederland ontvang 20 “uitnodigingssets 90+” op zaterdag 23 jan (of op dinsdag 26 januari) 2021.</p>

            <p>Als u meer mobiele ouderen wilt uitnodigen om naar de GGD vaccinatielocatie te reizen voor een Covid-19 vaccinatie, dan kunt u deze PDF uitprinten.</p>

            <ul>
                @auth
                    @foreach(\App\Http\Controllers\AssetController::$PDF as $pdf)
                        <li><a href="{{ route('pdf', $pdf) }}" target="_blank">{{ $pdf }}</a></li>
                    @endforeach
                @endauth
            </ul>
            <p>Deze uitnodiging is niet voor niet-mobiele ouderen die thuis gevaccineerd moeten worden. En ook niet voor mensen die in instellingen wonen.</p>
        </div>
    </article>
</x-app-layout>
