<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>
            {{ __('Accessibility') }}
            {{ config('app.name', 'BRBA') }}
        </title>
        @if(config('app.rijkshuisstijl'))
        <link rel="shortcut icon" href="{{ asset('theme/favicon.ico') }}" type="image/x-icon"/>
        <link rel="stylesheet" href="{{ asset('css/theme-rijkshuisstijl.css') }}">
        @else
        <link rel="shortcut icon" href="{{ asset('img/favicon.ico') }}" type="image/x-icon"/>
        <link rel="stylesheet" href="{{ asset('css/theme.css') }}">
        @endif
        <link rel="stylesheet" href="{{ url('css/app.css') }}">
    </head>
    <body>
        <x-language />
        <x-header>
            <x-navigation/>
        </x-header>

        <main>
            @if(app()->getLocale() == 'en')
                <article>
                    <div>
                        <h1>Accessibility</h1>
                        <p class="emphasized">We would like everyone to be able to use this website. If you, despite our efforts, encounter a page that is not accessible, or if you have any other questions, please <a href="https://www.toegankelijkheidsverklaring.nl/register/23333#verklaring-feedback-en-contactgegevens" rel="external" hreflang="nl">contact us (Dutch)</a>.</p>

                        <h2>What is an accessible website?</h2>
                        <p>An accessible website is usable for all visitors. To this end, there are functional-technical and editorial <a href="https://www.digitoegankelijk.nl/" rel="external" hreflang="nl">accessibility requirements (Dutch)</a> for government website. These are are described in the <a href="https://www.forumstandaardisatie.nl/standaard/digitoegankelijk-en-301-549-met-wcag-21" rel="external" hreflang="nl">accessibility standard <span lang="nl">"Digitoegankelijk"</span> EN 301 549 (Dutch)</a>.</p>

                        <h2>Accessibility statement</h2>
                        <p>The accessibility of this website is regularly audited by independent experts. You can view the status in the registry of accessibility statements.</p>
                        <ul>
                                <li><a href="https://www.toegankelijkheidsverklaring.nl/register/23333" rel="external" hreflang="nl">Consult the statement for <b>brba.nl</b> in the registry (Dutch)</a>.</li>
                            <li><a href="{{  url('documenten/WCAG.2.2.AA.onderzoek.-.web.test.brba.nl_home.-.1.0.pdf') }}" hreflang="nl" download>Download the report for most recent accessibility audit (PDF, 360 KB, Dutch)</a></li>
                        </ul>
                        <p>Note: the URL in the report differs from the actual URL. This is because the audit is performed on the test environment. On the production environment it would not be possible to test all functionality.</p>

                        <h2>Ensuring accessibility</h2>
                        <ul>
                            <li>Accessibility ‘by design’: accessibility is part of all steps of the website's design, construction and editorial process from the start.</li>
                            <li>Inspection: we regularly check (parts of) the website for accessibility. Both the functional-technical components as the editorial aspects. We resolve any found issues sustainably.</li>
                            <li>Employee knowledge: our employees keep their knowledge about accessibility up to date and apply it where necessary.</li>
                        </ul>

                    </div>
                </article>
            @else
                <article>
                    <div>
                        <h1>Toegankelijkheid</h1>
                        <p class="emphasized">Wij willen graag dat iedereen deze website kan gebruiken. Komt u toch een pagina tegen die niet toegankelijk is? Of heeft u een andere vraag? <a href="https://www.toegankelijkheidsverklaring.nl/register/23333#verklaring-feedback-en-contactgegevens" rel="external">Neem dan contact met ons op</a>.</p>

                        <h2>Wat is een toegankelijke website?</h2>
                        <p>Een toegankelijke website is voor alle bezoekers beter te gebruiken. Daarom gelden er functioneel-technische en redactionele <a href="https://www.digitoegankelijk.nl/" rel="external">toegankelijkheidseisen</a> voor websites van de overheid. Deze zijn beschreven in de <a href="https://www.forumstandaardisatie.nl/standaard/digitoegankelijk-en-301-549-met-wcag-21" rel="external">toegankelijkheidsstandaard Digitoegankelijk EN 301 549</a>.</p>

                        <h2>Toegankelijkheidsverklaring</h2>
                        <p>De toegankelijkheid van deze website wordt regelmatig getoetst door onafhankelijke deskundigen. De status kunt u bekijken in het register van toegankelijkheids­verklaringen.</p>
                        <ul>
                            <li><a href="https://www.toegankelijkheidsverklaring.nl/register/23333" rel="external">Raadpleeg de verklaring van <b>brba.nl</b> in het register</a>.</li>
                            <li><a href="{{  url('documenten/WCAG.2.2.AA.onderzoek.-.web.test.brba.nl_home.-.1.0.pdf') }}" download>Download het rapport van het meest recente toegankelijkheidsonderzoek (PDF, 360 KB)</a></li>
                        </ul>
                        <p>Let op: de URL in het rapport wijkt af van de werkelijke URL. Dit is omdat het onderzoek uitgevoerd wordt op de test-omgeving. Op de productie-omgeving is het niet mogelijk om alle functionaliteit te testen.</p>

                        <h2>Borging van toegankelijkheid</h2>
                        <ul>
                            <li>Toegankelijkheid ‘by design’: toegankelijkheid is vanaf de start onderdeel van alle stappen in het ontwerp-, bouw en redactionele proces van deze website.</li>
                            <li>Onderzoek: wij controleren regelmatig (onderdelen van) onze website op toegankelijkheid. Zowel voor de functioneel-technische onderdelen als de redactionele aspecten. Gevonden knelpunten lossen wij duurzaam op.</li>
                            <li>Kennis medewerkers: onze medewerkers houden hun kennis over toegankelijkheid op peil en passen dit waar nodig toe.</li>
                        </ul>
                    </div>
                </article>
            @endif
        </main>
        <x-footer/>
    </body>
</html>
