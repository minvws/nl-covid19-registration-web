<x-app-layout>
    <div class="flex-grow flex flex-col items-center px-4 pb-4 sm:pb-8">
        <div class="w-full sm:max-w-2xl">
            <div class="flex mb-4 justify-end">
                <h1 class="flex-auto">
                    {{ __('Additional documentation') }}
                </h1>
            </div>

            <p class="mb-4">
                {{ __('If you want to read the instruction manual first, please click here')}} <a href="{{ config('app.documentation_link') }}" target="_blank" rel="noreferrer">{{ config('app.documentation_link') }}</a>
            </p>

            <h2>
                Uitnodigingssets 90+
            </h2>

            <p class="mb-4">
                Iedere huisartspraktijk in Nederland ontvang 20 “uitnodigingssets 90+” op zaterdag 23 jan (of op dinsdag 26 januari) 2021.
            </p>
            <p class="mb-4">
                Als u meer mobiele ouderen wilt uitnodigen om naar de GGD vaccinatielocatie te reizen voor een Covid-19 vaccinatie, dan kunt u deze PDF uitprinten.
            </p>
            <ul class="mb-4">
                @auth
                    @foreach(\App\Http\Controllers\AssetController::$PDF as $pdf)
                        <ol><a href="{{ route('pdf', $pdf) }}" target="_blank">{{ $pdf }}</a></ol>
                    @endforeach
                @endauth
            </ul>
            <p class="mb-4">
                Deze uitnodiging is niet voor niet-mobiele ouderen die thuis gevaccineerd moeten worden. En ook niet voor mensen die in instellingen wonen.
            </p>
        </div>
    </div>
</x-app-layout>
