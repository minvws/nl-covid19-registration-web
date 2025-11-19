# REQUIREMENTS

## Vraagstelling

Een app die competent veilig besteldata kan opslaan
Het aantal velden en de validators zijn nog niet precies bekend maar dat zou niet al teveel mogen uitmaken.
Meer velden toevoegen met controles moet efficieent kunnen.

Ook moet de data veilig opgeslagen worden waarbij
de voorkant van de applicatie niet bij de opgestuurde data kan.

## Concept

- Data opsturen vanuit de webbrowser naar backend
- Op de frontend veilig opslaan
- Hidden URL's zijn geen security
- Minimal knowledge: er is geen kennis van de data mogelijk tenzij expliciet nodig.

## Definities

**Backend**: Applicatie die de gegevens kan uitlezen
**Frontend**: Applicatie die de website serveert
**Portaal**: Applicatie die in de webbrowser draait

## Eisen

- Paar velden met data met controle van soort inhoud bijvoorbeeld datum, nummertje, serienummer en opmerkingen.
- In de browser encrypten tegen de public key van de backend aan waarbij de private key niet bekend is op de frontend en niet in de webbrowser.
Gebruik hiervoor bij voorkeur libsodium seal boxes.
- Op de frontend nogmaals encrypten met AES-256-CBC naar een public key van de backend. (private key niet te vinden op de frontend).
- Opslaan in postgresQL. Metadata zoals welke userID dit deed en wanneer dit binnengekomen is encrypten en opslaan in de database met Xsalsa20, elk veld een unieke nonce/IV voor encryptie.
Gebruik hiervoor bij voorkeur libsodium secretbox.
- encryptie key komt uit memory en staat niet in een file binnen het product.
Het bestand .env levert de gegevens
- Data die niet op de frontend nodig is (timestamps aanmaken, ....) wordt in het AES-256-CBC encrypted veld gestopt. (Kennis minimalisatie op de frontend)
- Timestamps in data in ISO8601 formaat
- Controle op het uiterlijk van encrypte data uit de browser (is het valide base64)

## Software ontwikkeling

- Gebruik unittests voor alles
- Automatische deployment zodat ambachtelijk systeembeheer dit niet per ongeluk kan slopen

## Website / Portaal

- Login met 2FA.
- Doel van het product mag op geen enkele manier duidelijk zijn.
- Niet voor nu  en later ook zo min mogelijk.
- Verschillende user rollen, zodat later ook uit te breiden is dat meer mensen andere dingen mogen.
- De frontend javascript en html moeten door de middleware geserveerd worden na login. Niet public.
- Geen indexing door robots (robots.txt)
- Autoinfill uitgeschakeld
- Login en password zijn wel autoinfill. Omdat browser login storage beter is dan post-its.
- Velden die onthouden moeten worden (herhalend hetzelfde) staan in Local Storage
- Client doet check

### 2FA

- Eerst succesvolle login, daarna 2FA bevestigen, na foute 2FA opnieuw inloggen.

## User management

- Users die worden aangemaakt voor het bestellingen deel worden ge-onboard door wachtwoord uit te printen en 2FA token te syncen.
- Onboarding pas geslaagd na succesvolle 2FA controle.
- Management users die andere users kunnen aanmaken kunnen geen bestellingen doen

## Keyrolover support

- Bij elk bericht wordt opgeslagen voor welke public key het bericht bedoeld is
- Bij keyrolover wordt er in de applicatie een nieuwe public key gepubliceerd
- Frontend controleert of de public key supported is

## Systeem maatregelen

- SSL configuratie met TLS 1.3 en alleen de beste (niet weak op ssllabs.com) cipher suites
- A+ op ssllabs
- DNS CAA
- DNSSEC
- HTST voor lange tijd
- Disk encryptie met luks.
- SSH key only
- Geen root login
- Geen login voor root
- sudo met logging
- Database user mag bijna niks (b.v. geen delete / update of zelfs select van aangemaakte velden met data)

## Gebruikte Techniek

- Lavaral (PHP)
- PHP 8.2
- Bootstrap + TailwindCSS (HTML / CSS)
- GnuPG
- Libsodium (php-sodium, sodium-plus)
- Debian 10 buster
- PostgresQL 11
