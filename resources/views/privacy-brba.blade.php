<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Privacyverklaring. {{ config('app.name', 'BRBA') }}</title>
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
                        <h1>BRBA Privacy Statement</h1>

                        <p>
                            This privacy statement contains information on how the BRBA handles your
                            personal data. It also explains how and for what purpose this data will be
                            safely processed, what rights you have with regard to this processing and
                            how you can exercise those rights.
                        </p>

                        <h2>About the BRBA</h2>
                        <p>
                            BRBA (Beveiligde Registratie Bijzondere Assets, or secure registration of
                            sensitive assets) is a vaccination registration system for care providers
                            who are not directly connected to the CIMS, the RIVM’s central vaccination
                            registration system. Care providers can use the BRBA to register the
                            vaccination data of people they have vaccinated. This data is temporarily
                            stored before being transferred to the CIMS.
                        </p>
                        <p>
                            Care providers register vaccinations by manually entering data on the BRBA
                            website or by uploading a file. The data is encrypted as soon as it is
                            sent, and is then stored securely in the BRBA.
                        </p>

                        <h2>1. Who is responsible for processing the personal data?</h2>
                        <p>
                            The Minister of Health, Welfare and Sport is the Controller, i.e. the
                            person responsible for the processing operations carried out within BRBA.
                        </p>

                        <h2>2. For what purpose is personal data processed?</h2>
                        <p>
                            The purpose of the processing of data in BRBA is to transfer data about
                            COVID vaccinations to the RIVM to be stored in the CIMS, the central
                            registration system. The RIVM processes this data to measure the
                            effectiveness of the vaccination programme, to keep track of how many
                            people are vaccinated and to take action when necessary, such as in the
                            event of severe adverse reactions.
                        </p>

                        <h3>3. Grounds for the processing of personal data</h3>
                        <p>
                            The vaccinated person will be asked to give their explicit consent (opt in)
                            for the registration and subsequent sharing of their vaccination data with
                            the RIVM. In addition, the processing of health data in BRBA is necessary
                            for the implementation, coordination and monitoring of the Covid-19
                            vaccination programme, and is a task carried out in the public interest.
                            This is described in sections 6b and 6c the Public Health Act and in
                            section 3 of the RIVM Act.
                        </p>

                        <h2>4. What personal data is processed?</h2>
                        <p>
                            The data that is processed for the registration of vaccination data in BRBA
                            depends on whether the vaccinated person consents, via the care provider,
                            to their data being shared with the RIVM.
                        </p>
                        <p>
                            For the registration of the administered vaccine, the following anonymous
                            data is always processed. This data cannot be traced back to the vaccinated
                            person:
                        </p>

                        <ul>
                            <li>
                                Vaccination data, including the product name and batch number of the
                                vaccine, the number of vaccinations (1<sup>st</sup>, 2<sup>nd</sup>,
                                booster, etc.) and the date given;
                            </li>
                            <li>
                                Town/city of residence, or for residents of the Dutch Caribbean (BES
                                and CAS islands), the island code;
                            </li>
                            <li>
                                Optional: Year of birth of the person who received the vaccine;
                            </li>
                            <li>
                                AGB code of the practice that administered the vaccine.
                            </li>
                        </ul>

                        <p>
                            If the vaccinated person consents to their personal data being shared with
                            the RIVM, the following personal data is processed in addition to the above
                            data:
                        </p>

                        <ul>
                            <li>
                                Citizen service number (BSN) or COA care number;
                            </li>
                            <li>
                                Name, address, town/city of residence, date or year of birth. Some of
                                this data is entered by the care provider, then validated and
                                supplemented with data from the Personal Records Database (BRP) if you
                                have been identified with your BSN.
                            </li>
                        </ul>

                        <p>
                            It is important that only authorised people/organisations can register
                            vaccinations in BRBA. For that reason, account(s) are created for care
                            providers who want to register vaccination data in BRBA, unless they use an
                            UZI card. In addition, the personal data of users is processed for the
                            purpose of monitoring the proper functioning of the system, specifically
                            the IP addresses of systems that connect to the BRBA servers, the names and
                            email addresses of system users and the log data associated with the use of
                            the system.
                        </p>

                        <h2>5. Who is the personal data provided to?</h2>
                        <p>
                            The vaccination data is provided by the Ministry of Health, Welfare and
                            Sport to the RIVM. If the vaccinated person consents, via the care
                            provider, to their data being shared with the RIVM, all of the above data
                            of the vaccinated person is shared with the RIVM. If the vaccinated person
                            does not consent, only anonymous vaccination data, which cannot be traced
                            back to the vaccinated person, is shared.
                        </p>

                        <p>
                            For more information about data processing at the RIVM and any data sharing
                            by the RIVM, we refer you to the CIMS
                            <a href="https://www.rivm.nl/covid-19-vaccinatie/privacy" target="_top" rel="external noreferrer" aria-label="rivm.nl (opent externe website)">
                                website and privacy statement
                            </a>
                        </p>

                        <h2>6. Retention of personal data</h2>
                        <p>
                            Once the data in the register has been shared with the CIMS, and the RIVM
                            has confirmed safe receipt, the data will be deleted within two weeks. The
                            user’s email address will be retained for one year after the registration
                            of the vaccination data. Information required for the smooth operation of
                            the system (such as technical access and use logs) will be retained for two
                            years.
                        </p>

                        <h2>7. Your rights with regard to your personal data</h2>
                        <p>
                            You have a number of rights that allow you to retain control of your
                            personal data. You can find them
                            <a href="https://autoriteitpersoonsgegevens.nl/nl/onderwerpen/algemene-informatie-avg/rechten-van-betrokkenen" target="_top" rel="external noreferrer" aria-label="autoriteitpersoonsgegevens.nl (opens external website)">
                                here
                            </a>
                            , on the website of the Dutch Data Protection Authority. For BRBA, for
                            example, you have a right to access your personal data that we are
                            processing. You can exercise your rights by sending an email to <a href="mailto:privacy@brba.nl" target="_top" aria-label="Send email to privacy@brba.nl">privacy@brba.nl</a>.
                        </p>
                        <p>
                            Your data may already have been transferred to the RIVM and deleted from
                            BRBA. You can access data being processed by the RIVM at <a href="https://mijn.rivm.nl/" target="_top" rel="external noreferrer" aria-label="rivm.nl (opens external website)">mijn.rivm.nl</a>. You can find more
                            information on
                            <a href="https://www.rivm.nl/covid-19-vaccinatie/privacy/rechten-betrokkenen" target="_top" rel="external noreferrer" aria-label="rivm.nl (opens external website)">
                                the RIVM’s website
                            </a>
                            about contacting the RIVM to exercise your rights.
                        </p>

                        <h2>8. Questions and complaints</h2>
                        <p>
                            If you have any questions or complaints, you can send an email to <a href="mailto:privacy@brba.nl" target="_top" aria-label="Send email to privacy@brba.nl">privacy@brba.nl</a>. For a specific
                            question or to submit a complaint, you can also contact the Data Protection
                            Officer at the Ministry of Health, Welfare and Sport. You can do this by
                            sending an email to <a href="mailto:FG-VWS@minvws.nl" target="_top" aria-label="Send email to FG-VWS@minvws.nl">FG-VWS@minvws.nl</a>, or by
                            writing a letter to:
                        </p>

                        <address>
                            <div class="vcard">
                                <p class="adr">
                                    <span class="organization-name">Ministry of Health, Welfare and Sport</span><br>
                                    <span class="organization-attn">Attn: Data Protection Officer</span><br>
                                    <span class="organization-unit">Governance and Political Affairs Directorate</span><br>
                                    <span class="street-address">Postbus 20350</span><br>
                                    <span class="postal-code">2500 EJ</span> <span class="locality">The Hague</span>
                                </p>
                            </div>
                        </address>

                        <p>
                            You are also entitled to make a complaint to the
                            <a href="https://autoriteitpersoonsgegevens.nl/nl/contact-met-de-autoriteit-persoonsgegevens/informatie-en-meldpunt-privacy" target="_top" rel="external noreferrer" aria-label="autoriteitpersoonsgegevens.nl (opens external website)">
                                Dutch Data Protection Authority
                            </a>
                            or the courts about the processing of your personal data.
                        </p>

                        <h2>9. Security of your personal data</h2>
                        <p>
                            The Minister of Health, Welfare and Sport takes the protection of your data
                            seriously. Appropriate measures have been put in place to prevent misuse,
                            loss, unauthorised access, accidental disclosure and unauthorised
                            modification. The effectiveness of these measures is reviewed on an ongoing
                            basis.
                        </p>

                        <h2>10. Amendment of the Privacy Statement</h2>
                        <p>
                            This Privacy Statement may be amended. When this happens, we will publish
                            the updated privacy statement on our website and it will take effect
                            immediately. This Privacy Statement was last updated on: <time datetime="2022-12-20">20 december 2022</time>
                        </p>
                    </div>
                </article>
            @else
                <article>
                    <div>
                        <h1>Privacyverklaring BRBA</h1>

                        <p>
                            In deze privacyverklaring vindt u alle informatie over hoe BRBA omgaat met
                            persoonsgegevens. Ook is in deze verklaring te lezen hoe en waarvoor deze
                            gegevens veilig worden verwerkt, welke rechten u heeft met betrekking tot
                            deze verwerkingen en hoe u een beroep doet op deze rechten.
                        </p>

                        <h2>Over BRBA</h2>
                        <p>
                            BRBA (Beveiligde Registratie Bijzondere Assets) is een vaccinatie
                            registratiesysteem voor zorgverleners die geen directe koppeling hebben met
                            het centrale vaccinatie registratiesysteem CIMS van het RIVM. Zorgverleners
                            die gebruik maken van BRBA registreren hierin vaccinatiegegevens van
                            personen die zij hebben gevaccineerd. Deze gegevens worden tijdelijk
                            opgeslagen en vervolgens doorgeleverd naar CIMS.
                        </p>
                        <p>
                            Zorgverleners registreren vaccinaties door gegevens handmatig in te voeren
                            op de webpagina van BRBA of door een bestand te uploaden. Vanaf het moment
                            dat gegevens worden verzonden, is de data versleuteld en wordt deze
                            beveiligd in BRBA opgenomen.
                        </p>

                        <h2>1. Wie is verantwoordelijk voor de verwerking van de persoonsgegevens?</h2>
                        <p>
                            De Minister van Volksgezondheid, Welzijn en Sport is de
                            verwerkingsverantwoordelijke voor de verwerkingen die gedaan worden binnen
                            BRBA.
                        </p>

                        <h2>2. Met welk doel worden persoonsgegevens verwerkt?</h2>
                        <p>
                            Het doel van de verwerking van gegevens in BRBA is het doorleveren van
                            gegevens over COVID-vaccinaties aan het RIVM ten behoeve van het centrale
                            registratiesysteem CIMS. Het RIVM verwerkt deze gegevens om de
                            effectiviteit van het vaccinatieprogramma te meten, bij te houden hoeveel
                            mensen zijn gevaccineerd en acties te nemen als dat nodig is, bijvoorbeeld
                            bij ernstige bijwerkingen.
                        </p>

                        <h3>3. Grondslag voor het verwerken van persoonsgegevens</h3>
                        <p>
                            Voor het registreren en vervolgens delen van vaccinatiegegevens met het
                            RIVM wordt aan de gevaccineerde uitdrukkelijke toestemming gevraagd middels
                            een <em>opt-in</em>. Daarnaast is de verwerking van gezondheidsgegevens in
                            BRBA noodzakelijk met het oog op de uitvoering, coördinatie en monitoring
                            van het vaccinatieprogramma Covid-19 en een taak van algemeen belang. Dit
                            is beschreven in de Wet publieke gezondheid, artikel 6b en 6c, en de Wet op
                            het RIVM, artikel 3.
                        </p>

                        <h2>4. Welke persoonsgegevens worden verwerkt?</h2>
                        <p>
                            Welke gegevens worden verwerkt voor de registratie van vaccinatiegegevens
                            in BRBA is afhankelijk van de toestemming die de gevaccineerde al dan niet
                            heeft gegeven via de zorgverlener om gegevens te mogen delen met het RIVM ( <em>opt-in</em>).
                        </p>

                        <p>
                            Voor de registratie van het toegediende vaccin worden altijd de volgende
                            anonieme gegevens verwerkt, die niet te herleiden zijn naar de
                            gevaccineerde:
                        </p>

                        <ul>
                            <li>
                                vaccinatiegegevens, waaronder productnaam en batchnummer van de
                                vaccinatie, vaccinatie aantal (1<sup>e</sup>, 2<sup>e</sup>, booster
                                etc.), toediendatum;
                            </li>
                            <li>
                                woonplaats of voor inwoners BES- en CAS-eilanden de eilandcode;
                            </li>
                            <li>
                                optioneel: geboortejaar van de persoon die het betreffende vaccin heeft
                                ontvangen;
                            </li>
                            <li>
                                AGB-code van de verantwoordelijke praktijk.
                            </li>
                        </ul>

                        <p>
                            Wanneer de gevaccineerde toestemming heeft gegeven zijn persoonsgegevens te
                            mogen delen met het RIVM (<em>opt-in</em>), dan worden naast bovenstaande
                            gegevens ook persoonsgegevens van hem verwerkt:
                        </p>
                        <ul>
                            <li>
                                Burgerservicenummer (BSN) of COA-zorgnummer;
                            </li>
                            <li>
                                Naam, adres, woonplaats, geboortedatum of -jaar. Een deel van deze
                                gegevens wordt ingevoerd door de zorgverlener en daarna gevalideerd en
                                aangevuld met gegevens uit het BRP indien identificatie via het BSN
                                heeft plaatsgevonden.
                            </li>
                        </ul>
                        <p>
                            Het is van belang dat alleen bevoegde personen/organisaties vaccinaties
                            kunnen registreren in BRBA. Daarom worden voor zorgverleners die
                            vaccinatiegegevens willen registeren in BRBA account(s) aangemaakt, voor
                            zover zij geen gebruik maken van een UZI-pas. Daarnaast worden er
                            persoonsgegevens van gebruikers verwerkt voor het bewaken van en een goede
                            werking van het systeem, namelijk het IP-adres van systemen die verbinding
                            maken met de servers van BRBA; naam en e-mailadres van de gebruikers van
                            het systeem; en loggegevens die met het gebruik van het systeem
                            samenhangen.
                        </p>

                        <h2>5. Aan wie worden persoonsgegevens verstrekt?</h2>
                        <p>
                            De vaccinatiegegevens worden door VWS verstrekt aan het RIVM. Wanneer de
                            gevaccineerde toestemming (een <em>opt-in</em>) heeft gegeven via de
                            zorgverlener om gegevens te delen met het RIVM worden alle bovengenoemde
                            gegevens van de gevaccineerde gedeeld met het RIVM. Wanneer er geen sprake
                            is van een <em>opt-in</em> worden alleen anonieme vaccinatiegegevens
                            gedeeld die niet herleidbaar zijn naar de gevaccineerde.
                        </p>

                        <p>
                            Voor meer informatie over de gegevensverwerking bij het RIVM en eventuele
                            deling van gegevens door het RIVM, verwijzen wij u naar
                            <a href="https://www.rivm.nl/covid-19-vaccinatie/privacy" target="_top" rel="external noreferrer" aria-label="rivm.nl (opent externe website)">
                                de website en privacyverklaring
                            </a>
                            van het CIMS.
                        </p>

                        <h2>6. Bewaren van persoonsgegevens</h2>
                        <p>
                            De gegevens in het register worden uiterlijk twee weken nadat deze met CIMS
                            zijn gedeeld, en het RIVM de goede ontvangst heeft bevestigd, verwijderd.
                            Het e-mailadres van de gebruiker wordt een jaar bewaard na het registreren
                            van vaccinatiegegevens. Informatie in het systeem voor de goede werking
                            (bijvoorbeeld technische logging van toegang of gebruik) wordt twee jaar
                            bewaard.
                        </p>

                        <h2>7. Uw rechten ten aanzien van uw persoonsgegevens</h2>
                        <p>
                            U heeft een aantal rechten om controle te houden over uw persoonsgegevens.
                            Deze kunt u
                            <a href="https://autoriteitpersoonsgegevens.nl/nl/onderwerpen/algemene-informatie-avg/rechten-van-betrokkenen" target="_top" rel="external noreferrer" aria-label="autoriteitpersoonsgegevens.nl (opent externe website)">
                                hier
                            </a>
                            vinden op de site van de Autoriteit Persoonsgegevens. Voor BRBA heeft u
                            bijvoorbeeld het recht op inzage van de persoonsgegevens die wij van u
                            verwerken. U kunt de rechten uitoefenen door een bericht te sturen naar
                            <a href="mailto:privacy@brba.nl" target="_top" aria-label="Stuur e-mail naar privacy@brba.nl">privacy@brba.nl</a>
                        </p>

                        <p>
                            Mogelijk zijn uw gegevens al doorgestuurd naar het RIVM en daarna uit BRBA
                            verwijderd. De gegevens die door het RIVM worden verwerkt kunt u inzien op
                            <a href="https://mijn.rivm.nl/" target="_top" rel="external noreferrer" aria-label="rivm.nl (opent externe website)">mijn.rivm.nl</a>.
                            Meer informatie over de uitoefening van uw rechten bij het RIVM kunt u vinden op
                            <a href="https://www.rivm.nl/covid-19-vaccinatie/privacy/rechten-betrokkenen" target="_top" rel="external noreferrer" aria-label="rivm.nl (opent externe website)">
                                de website van het RIVM
                            </a>
                            .
                        </p>

                        <h2>8. Vragen en klachten</h2>
                        <p>
                            Bij vragen of klachten kunt u een bericht te sturen naar
                            <a href="mailto:privacy@brba.nl" target="_top" aria-label="Stuur e-mail naar privacy@brba.nl">privacy@brba.nl</a>.
                            Voor een specifieke vraag of het indienen van een klacht kunt u ook contact opnemen met de
                            Functionaris voor Gegevensbescherming van VWS. Dat kan op twee manieren.
                            Stuur een mail naar:
                            <a href="mailto:FG-VWS@minvws.nl" target="_top" aria-label="Stuur e-mail naar FG-VWS@minvws.nl">FG-VWS@minvws.nl</a>.
                            Of schriftelijk:
                        </p>

                        <address>
                            <div class="vcard">
                                <p class="adr">
                                    <span class="organization-name">Ministerie van Volksgezondheid, Welzijn en Sport</span><br>
                                    <span class="organization-attn">t.a.v. Functionaris voor Gegevensbescherming</span><br>
                                    <span class="organization-unit">Directie Bestuurlijke en Politieke Zaken</span><br>
                                    <span class="street-address">Postbus 20350</span><br>
                                    <span class="postal-code">2500 EJ</span> <span class="locality">Den Haag</span>
                                </p>
                            </div>
                        </address>

                        <p>
                            U heeft altijd het recht een klacht over de verwerking van uw
                            persoonsgegevens in te dienen bij de
                            <a href="https://autoriteitpersoonsgegevens.nl/nl/contact-met-de-autoriteit-persoonsgegevens/informatie-en-meldpunt-privacy" target="_top" rel="external noreferrer" aria-label="autoriteitpersoonsgegevens.nl (opent externe website)">
                                Autoriteit Persoonsgegevens
                            </a>
                            of bij de rechter.
                        </p>

                        <h2>9. Beveiliging van uw persoonsgegevens</h2>
                        <p>
                            De Minister van Volksgezondheid, Welzijn en Sport neemt de bescherming van uw gegevens serieus en er
                            zijn passende maatregelen getroffen om misbruik, verlies, onbevoegde toegang,
                            ongewenste openbaarmaking en ongeoorloofde wijziging tegen te gaan.
                            De effectiviteit van deze maatregelen wordt voortdurend beoordeeld.
                        </p>

                        <h2>10. Wijziging privacyverklaring</h2>
                        <p>
                            Deze privacyverklaring kan worden gewijzigd.
                            In dat geval zullen wij de gewijzigde privacyverklaring op onze website publiceren, waarna deze privacyverklaring direct van kracht is.
                            Laatste update van deze privacyverklaring is:
                            <time datetime="2022-12-20">20 december 2022</time>
                            .
                        </p>
                    </div>
                </article>
            @endif
        </main>
        <x-footer/>
    </body>
</html>
