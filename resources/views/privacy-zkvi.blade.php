<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Privacyverklaring. {{ config('app.name', 'ZKVI') }}</title>
        <link rel="preload" media="screen and (max-width: 767px)" href="/img/ro-logo-mobile.svg" as="image">
        <link rel="preload" media="screen and (min-width: 768px)" href="/img/ro-logo.svg" as="image">
        <link rel="preload" href="/fonts/RO-SansWebText-Regular.woff2" as="font">
        <link rel="preload" href="/fonts/RO-SansWebText-Bold.woff2" as="font">
        <link rel="stylesheet" href="{{ url('css/app.css') }}">
        <style type="text/css">
          main.privacystatement{
            max-width: 1200px;
            margin:0 auto;
          }
          .privacystatement article.content{
            max-width: 66.66667%;
            padding-right: 16px;
            padding-left: 16px;
            margin:0 auto;
          }
          .privacystatement h2{
            font-size: 1.80203rem;
            line-height: 1.38732;
          }
          .privacystatement ol,
          .privacystatement ul{
            list-style-type: none;
            margin-bottom: 1em;
          }
          .privacystatement li{
            position: relative;
            padding-left: calc(7px + 0.75rem)
          }
          .privacystatement li:before{
            position: absolute;
            left: 0;
            content: "";
            background: #000;
            display: block;
            text-indent: -0.1em;
            width: 7px;
            height: 7px;
            top: 9.5px;
          }
          .privacystatement p{
            margin-bottom:1.25rem;
          }
          .privacystatement a{
            color: #01689b;
          }
          .privacystatement a:hover{
            color: #01496d
          }
          a.external {
            position: relative;
            padding-left: 1rem;
          }
          a.external::before {
	          content: "";
	          font-family: "RO Icons";
	          font-size: .7rem;
	          font-weight: normal;
	          line-height: inherit;
	          -webkit-font-smoothing: antialiased;
	          -moz-osx-font-smoothing: grayscale;
	          position: absolute;
	          top: 3px;
	          left: 2px;
          }
        </style>
    </head>
    <body class="bg-wit text-zwart font-sans antialiased min-h-screen flex flex-col">
      <x-header />
      <x-skip-to-content />
      <x-language />
      <x-navigation />

      <main class="privacystatement">
        <article class="content">
          <header class="mt-8">
            <h1>Privacyverklaring ZKVI.</h1>
          </header>

          <p>In deze privacyverklaring vindt u alle informatie over hoe ZKVI omgaat met
            persoonsgegevens. Ook is in deze verklaring te lezen hoe en waarvoor
            deze gegevens veilig worden verwerkt, welke rechten u heeft met
            betrekking tot deze verwerkingen en hoe u een beroep doet op deze
            rechten.</p>

          <h2>Over ZKVI</h2>
          <p>ZKVI (Beveiligde
              Registratie Bijzondere Assets (ZKVI) is een systeem dat is opgezet om
              vaccinaties te registreren in een centraal register.
          </p>

          <h3>Het registreren kan op twee manieren:</h3>
          <ol>
              <li>Door middel van
                      een geautomatiseerde aanlevering via de zorgverlener, zoals de GGD
                      of de huisarts. Die gegevens worden versleuteld en beveiligd
                      aangeleverd en opgeslagen in ZKVI
              <li>Door het
                      handmatig invoeren van de gegevens in de webpagina. Vanaf het moment
                      dat gegevens worden verzonden, is de data versleuteld en wordt deze
                      beveiligd in ZKVI opgenomen.
          </ol>

          <h2>1. Wie is verantwoordelijk voor de verwerking van de persoonsgegevens?</h2>
          <p>De Minister van
              Volksgezondheid, Welzijn en Sport is de verwerkingsverantwoordelijke
              voor de verwerkingen die gedaan worden binnen ZKVI.</p>

          <h2>2. Met welk doel worden persoonsgegevens verwerkt?</h2>
          <p>Het doel van de
              voorgenomen gegevensverwerkingen in ZKVI is het waarborgen van goede
              en veilige patiëntenzorg in het kader van het vaccinatieprogramma
              tegen COVID-19. Het centraal registreren van (persoons)gegevens van
              de vaccinaties geeft op een aantal manieren inzicht die noodzakelijk
              zijn voor de goede werking van het vaccinatieprogramma. De in ZKVI
              opgeslagen vaccinatiegegevens ondersteunen het RIVM bij het monitoren
              van, en anticiperen of reageren op incidenten. Deze gegevens helpen
              het RIVM om tijdig mensen te waarschuwen als er problemen zijn met
              een batch van het vaccin.</p>

          <h3>Doelen die met het centraal registreren worden beoogd zijn de volgende:</h3>
          <ol>
              <li>Bestrijding van
                      de pandemie door snel en nauwkeurig inzicht te krijgen in de
                      bijdrage van vaccinatie hieraan, mede in verband met al dan niet
                      kunnen afschalen van de (landelijke of lokale) maatregelen.
              <li>Inzicht krijgen
                      in de vaccinatiegraad van de bevolking (o.a. de verschillende
                      doelgroepen voor vaccinatie) om maatschappelijke vragen hierover te
                      beantwoorden en om het programma bij te sturen als doelgroepen
                      onvoldoende bereikt blijken te worden.
              <li>Inzicht krijgen
                      in de effectiviteit van de verschillende vaccins (o.a. bij de
                      verschillende doelgroepen) om het vaccinatieprogramma in samenhang
                      met andere maatregelen voor de bestrijding van de pandemie te kunnen
                      bijsturen.
              <li>Ten aanzien van
                      veiligheid: het verbeteren van betrouwbaarheid van data om de
                      veiligheid te kunnen monitoren en te kunnen ingrijpen bij
                      calamiteiten. Deze situatie kan zich bijvoorbeeld voordoen bij
                      ernstige bijwerkingen en wanneer blijkt dat vaccinbatch niet/zeer
                      beperkt effectief is.
              <li>Vaccinatiestatus
                      inzichtelijk maken voor de gevaccineerde.
              <li>De arts die een
                      positieve COVID-19 diagnose vaststelt kan eenvoudig de
                      vaccinatiestatus opvragen om te voldoen aan de wettelijke meldplicht
                      die op hem rust (signalering vaccinfalen).
          </ol>

          <h2>3. Grondslag voor het verwerken van persoonsgegevens</h2>
          <p>De grondslag voor de
              verwerking van persoonsgegevens ZKVI is het Rijksvaccinatieprogramma.
              Met de uitvoering van de COVID-19 vaccinaties worden gegevens
              verwerkt omdat deze noodzakelijk zijn voor een taak van algemeen
              belang, respectievelijk een taak in het kader van de uitoefening van
              het openbaar gezag dat aan het Ministerie van VWS en het RIVM is
              opgedragen. Door de verankering daarvan in wetten en besluiten is de
              verwerking (deels) ook een uitvoering van een wettelijke
              verplichting. Juridisch zitten daar de volgende wettelijke bepalingen
              aan gekoppeld.</p>

          <p>De grondslag voor de
              verwerkingen binnen ZKVI ligt besloten in artikel 6, eerste lid,
              onder e en c AVG jo. artikel 6b, eerste en tweede lid Wpg jo. artikel
              11, tweede lid Besluit publieke gezondheid jo. artikel 3, onder e,
              Wet RIVM jo. artikel 2 Besluit ex artikel 3, eerste lid, onderdeel a
              Wet RIVM.</p>

          <h2>4. Welke persoonsgegevens worden verwerkt?</h2>
          <p>Voor de registratie
              van vaccinatiegegevens worden de volgende persoonsgegevens verwerkt:</p>
          <ul>
              <li>vaccinatiegegevens,
                      waaronder productnaam en batchnummer van de vaccinatie,
                      uitvoerdatum, uitvoerende instantie;
              <li>basisproces:
                      identificerend gegeven van de persoon die het betreffende vaccin
                      heeft ontvangen (bijvoorbeeld BSN).

              <li>afwijking van
                      het basisproces: als iemand niet over een BSN beschikt dan worden
                      NAW gegevens en relevante contactgegevens vastgelegd;
              <li>indicaties over
                      de persoon die de vaccinatie ontvangt, zoals de indicatie ‘COVID
                      medische indicatie’ (ja/nee) of ‘zorgverlener’ (ja / nee), die
                      door een zorgverlener zijn aangeleverd;
              <li>geboortejaar
                      van de persoon die het betreffende vaccin heeft ontvangen;
              <li>eventueel
                      identificatie (BIG nummer) van de zorgverlener die het vaccin heeft
                      toegediend.
          </ul>

          <p>Daarnaast worden de volgende persoonsgegevens verwerkt voor het bewaken en
          een goede werking van het systeem:</p>
          <ul>
              <li>IP-adres van systemen die verbinding maken met de servers van ZKVI;
              <li>naam van de gebruikers van het systeem;
              <li>e-mailadres van de gebruikers van het systeem;
              <li>systeemhandelingen en log-gegevens die daarmee samenhangen, zoals
                  aanmelden, registreren van vaccinatie, opvragen van informatie uit het
                  systeem.
          </ul>

          <h2>5. Statistische informatie</h2>
          <p>Op basis van de gegevens komt statistische informatie beschikbaar
              over het aantal ingeënte personen en de vaccinatiegraad.</p>

          <h2>6. Aan wie worden persoonsgegevens verstrekt?</h2>
          <p>De persoonsgegevens worden door VWS verstrekt aan organisaties die een
              directe relatie hebben met de doelen die hiervoor zijn genoemd.</p>

          <h2>7. Bewaren van persoonsgegevens</h2>
          <p>De gegevens in het register worden 20 jaar bewaard, zoals dat wordt
              gevraagd in artikel 6b van de Wet publieke gezondheid. Informatie
              in het systeem voor de goede werking (bijvoorbeeld technische
              logging van toegang of gebruik) wordt twee jaar bewaard.</p>

          <h2>8. Uw rechten ten aanzien van uw persoonsgegevens</h2>
          <p>U heeft een aantal
              rechten om controle te houden over uw persoonsgegevens. Deze kunt u
              hier vinden op de site van de Autoriteit Persoonsgegevens. Voor ZKVI
              heeft u bijvoorbeeld het recht op inzage van de persoonsgegevens die
              wij van u verwerken. U kunt de rechten uitoefenen door een bericht te
              sturen naar {{ config("app.privacy_email") }}</p>

          <address>
            <p>Voor een specifieke
                vraag of het indienen van een klacht neemt u contact op met de
                Functionaris voor de Gegevensbescherming van VWS. Dat kan op twee
                manieren. Stuur een mail naar: <a href="mailto:FG-VWS@minvws.nl" target="_top" aria-label="Stuur e-mail naar FG-VWS@minvws.nl">FG-VWS@minvws.nl</a>.
                Of schriftelijk:
            </p>

            <div class="vcard">
              <p class="adr">
                <span class="organization-name">Ministerie van Volksgezondheid, Welzijn en Sport</span><br>
                <span class="organization-unit">Directie Bestuurlijke en Politieke Zaken</span><br>
                <span class="street-address">Postbus 20350</span><br>
                <span class="postal-code">2500 EJ</span> <span class="locality">Den Haag</span>
              </p>
            </div>

            <p>U hebt altijd het recht een klacht over de verwerking van uw
            persoonsgegevens in te dienen bij de
            <a href="https://autoriteitpersoonsgegevens.nl/nl/contact-met-de-autoriteit-persoonsgegevens/informatie-en-meldpunt-privacy" target="_top" rel="noreferrer" class="external" aria-label="autoriteitpersoonsgegevens.nl (opent externe website)">Autoriteit Persoonsgegevens</a> of bij de rechter.</p>
          </address>

          <h2>9. Beveiliging van uw persoonsgegevens</h2>
          <p>De Minister van
              Volksgezondheid, Welzijn en Sport neemt de bescherming van uw
              gegevens serieus en nemen passende maatregelen om misbruik, verlies,
              onbevoegde toegang, ongewenste openbaarmaking en ongeoorloofde
              wijziging tegen te gaan. De effectiviteit van deze maatregelen wordt
              voortdurend beoordeeld.</p>

          <h2>10. Wijziging privacyverklaring</h2>
          <p>Deze
              privacyverklaring kan worden gewijzigd. In dat geval zullen wij de
              gewijzigde privacyverklaring op onze website publiceren, waarna deze
              privacyverklaring direct van kracht is. Laatste update van deze
              privacy verklaring is: <time datetime="2021-01-04">4 januari 2021</time>.</p>
        </article>
      </main>
      <x-footer />
    </body>
</html>
