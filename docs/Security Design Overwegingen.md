# braniebananie crypto / security informatie

```text
Datum: 9 januari 2021
Auteur: Mendel Mobach
Versie: 0.10
Status: Request for Comment - Needs translation.
```

Deze versie is niet de finale versie, er is expliciet de mogelijkheid tot commentaar en aanvullingen.

Deze versie is incompleet.

Table 1: Versie historie

| Versie | Datum | Auteur | Samenvatting |
|--|--|--|--|
| 0.1 | 2020-12-23 | MM | |
| 0.9 | 2020-12-24 | MM | |
| 0.10 | 2021-01-09 | AJ | VPN voor Keiko |

Met dank aan:

- Brenno de Winter
- Dirk-Willem van Gulik
- Anne Jan Brouwer
et. al.

## Definities

**Authenticatie**: Bewijzen van identiteit

**Insecure world**: Applicatiedeel dat vanaf "publiek" bereikbaar is

**Secure world**: Applicatiedeel dat zeer beperkt bereikbaar is

**authenticator**: google authenticator of een vergelijkbare app

## Uitgifte wachtwoorden en 2FA

### 2FA Techniek

Er is gekozen om voor 2FA gebruik te maken van de standaard "TOTP"

Hiermee kan door een gebruiker op een veilige manier geauthenticeerd
worden.

Uit beperkingen die in authenticator zitten is het slechts mogelijk
om SHA-1 met 6 cijfers als code uit te rollen. Aangezien codes slechts
30 seconden geldig zijn is dit meer dan voldoende om te voldoen
aan de huidige standaarden die vereist zijn voor 2FA.

[Todo: standaarden zoeken]

### Aanmaken gebruiker

Beheerders kunnen gebruikers aanmaken door het invullen van
een emailadres en een volledige naam.

Hierna wordt het wachtwoord geprint zodat deze aan de gebruiker
meegegeven kan worden.

Ook wordt er een QR-code getoont die de gebruiker dient te scannen
met de authenticator. Nadat deze gescant is dient de
huidige getoonde code in authenticator te worden ingevoerd.
Is dit succesvol dan is de gebruiker aangemaakt en kan de gebruiker
vanaf dan inloggen.

### Lengte en tekenset wachtwoord

Aangezien het wachtwoord met een duidelijk font geprint kan
worden is het niet nodig om een andere beperking dan de standaard
ascii tekenset (US-keyboard) aan te houden.

Voor de lengte van het wachtwoord is het noodzakelijk om
dit niet te lang om in te typen te maken maar ook niet te kort
dat het te makkelijk te raden zou zijn.

Het is daarom aangeraden om het wachtwoord tussen de 10 en 13
tekens te maken. De lengte van het wachtwoord varieeren geeft
ook entropie en maakt het gokken van het wachtwoord door
een aanvaller nog moeilijk.

## Datatransport beveiliging

Het datatransport dient versleuteld zijn met HTTPS TLS 1.3 en TLS 1.2 met de juiste ciphers en PFS (of soortgelijk – dus dat een key compromise op dag 10 niet leidt tot confidentialiteit verlies van dag 1-9).  Op de test van Qualys SSL Lab zal een A+ gehaald dienen te worden. Hiernaast zal aan de eisen van de BIO voldaan moeten worden.

Uit privacy- en security-overwegingen volstaat het niet data slechts op transport-niveau te versleutelen. Op de de endpoint van de bovengenoemde TLS verbinding mag de data niet leesbaar aanwezig zijn. Dit zorgt ervoor at er een gesplitste backend is en daardoor er defense-in-depth ontstaat.

Op de backend zal voor beheer het 4-eyes principe worden toegepast.

### Inzage en beheer systeem

Dit betreft het systeem genaamd Keiko, hier voor gelden alle bovenstaande regels, daarnaast is voor toegang tot de web interface een VPN (TODO: omschrijving VPN implementatie details) verbinding vereist.  

## Encryptie lagen

### Client side

Op de client wordt de data voor verzending versleuteld met libsodium X25519 en XSalsa20-Poly1305
Daarna wordt dit verzonden via een TLS1.3 (of 1.2 met goede ciphers) verbinding naar de webserver.

### Frontend side

Op de frontend (de ontvangende webserver) worden de aangekomen berichten niet ontsleuteld, maar slecht voorzien van meer metadata zoals welke gebruiker dit heeft aangeleverd en daarna ingepakt in op basis van een RSA public key en opgeslagen voor verdere verwerking binnen de secure world.

### Database storage

Data die wordt opgeslagen in de database wordt encrypted met XSalsa20 en Poly1305 MAC te authenticatie.

### Disk encryption

Disk encryptie zal plaatsvinden met een BIO conform proces en eisen.

## Keyrollover

Ten bate van keyrollover wordt er op de frontend gecontroleerd of de sleutel waartegen de opgestuurde data is versleuteld.
Indien er een nieuwe sleutel is wordt het bericht afgekeurd en zal dit opnieuw verzonden moeten worden.
Op de webserver van de frontend is het laden van een nieuwe RSA sleutel een technisch eenvoudig proces. (configuratie).
Ten bate van identificatie wordt voor elk bericht en elk dataveld opgeslagen met welke sleutelID's deze zijn versleuteld.

## Serverside

De opslag op de server vind plaats in een SQL database en in een in-memory redis database.

Op de database en applicatie servers zal encryption-at-rest (harddisk versleuteling) worden toegepast met een encryptie en sleutelbeheer conform BIO.

In de redis memory database worden de shared-secrets opgeslagen zodat deze door de applicatie te raadplegen zijn.

In de SQL database zal op alle velden die privacy gevoelige informatie bevatten versleuting worden toegepast door de applicatie. De versleuteling is op basis van een X25519 private key en XSalsa20-Poly1305 stream.

De sleutels voor de database encryptie zullen worden opgeslagen op de HSM.

Gezien de data per veld apart encrypted is opgeslagen kan er zonder problemen via de normale gangbare beheersprocessen een backup gemaakt worden. Deze back-ups zullen versleuteld dienen te worden met een public/private encryptiemethode waarvan de private sleutel niet op de servers aanwezig is.

De decryptiesleutel voor backups zal volgens een BIO conform proces gebruikt kunnen worden indien de backups teruggezet dienen te worden.

## Eenrichtingsverkeer

Er is slechts vanuit de secureworld de mogelijk tot het initieeren van communicatie, hiermee is het niet mogelijk om de achterliggende systemen
te overladen met informatieverzoeken. Terugmeldingen worden ook vanuit de secureworld geinitieerd en daarmee is er slechts vanuit 1 richting
verkeersinitiatie mogelijk. Het aanvalsvlak op de achterliggende systemen is hiermee enorm verkleind aangezien er geen actieve
services worden aangeboden.

### Notificaties

Indien er foutmeldingen over de inhoud van de data (data = incorrect) aan de gebruiker verstuurd dienen te worden
wordt dit vanuit de secure world geinitieerd en aan de private beschermde API van de webserver in de insecure world aangebonden.

De website (browser) van de gebruiker controleert regelmatig of er nieuwe berichten zijn, en indien deze er zijn
en het niet storend is voor het invoerproces zal deze melding worden getoont.

## Certificaten

Voor de backend zal gebruik moeten worden gemaakt van PKI-Overheid EV-certificaten^[^1]^ en de app zal controle van het certificaat doen op basis van de normale (Subject) controles, CA pinning, DNS CAA records en de DNS van de backend zal DNSsec gesigneerd dienen te zijn.

Gezien de recente G3 situatie verdient het hierbij aanbeveling om, waar mogelijk, gebruik te maken van de M2M certificaten van de PKI Overheid (welke beter geisioleerd zijn van het World CAB forum en google.com haar wensen).

Clients dienen zich niet te identificeren met een certificaat. De toegevoegde waarde van een certificaat is nihil gezien de inhoud al versleuteld is (zie Versleutelen verstuurde data). Terwijl dit al gauw tot een zeer hoog niveau van traceerbaarheid zou leiden – met volledig verlies van de privacy.&nbsp;
Het registreren/ondertekenen van een client certificaat zou ook geautomatiseerd dienen te gebeuren zonder extra controles ten opzichte van de andere processen. Om deze reden is de eerder genoemde patat-drempel zo belangrijk.&nbsp;
Het dient mogelijk te zijn om 'goedkoop^[^2]^' vast te stellen of een binnenkomend bericht echt genoeg is om resources te vragen. Zodat een DOS goedkoop kan worden afgevangen.

De overwegingen hierbij zijn:

- PKI overheid EV heeft een hele lijst met eisen waaraan voldaan dient te worden.^[^3]^
- CA pinning zorgt ervoor dat slechts 1 CA toegestaan is voor dit gebruikelijk
- DNS CAA zorgt er ook voor dat er slechts de gepubliceerde CA toegestaan is (en dit kan eventueel ook onderdeel uitmaken van een pin in de app).
- DNSsec is nodig om DNS geauthenticeerd is en valse data tegen te gaan

### Ciphers

Indien het device het ondersteund zal er gebruik gemaakt dienen te worden van TLS 1.3 omdat deze vele voordelen heeft ten opzichte TLS 1.2 in niet meer ondersteunde onveilige communicatiemogelijkheden. Ook bij een niet perfecte configuratie is de kans op een mogelijke niet goede encryptie zeer sterk beperkt.

Toegestane TLS strings voor communicatie:

*TLS\_AES\_128\_GCM\_SHA256
TLS\_AES\_256\_GCM\_SHA384
ECDHE-RSA-AES128-GCM-SHA256
ECDHE-RSA-AES128-SHA256
ECDHE-RSA-AES256-GCM-SHA384
ECDHE-RSA-AES256-SHA384*

### Opslag tijdelijk sleutels  (empheral keys)

#### Backend

Op de backend zullen de sleutels die genereerd worden op basis van random verkregen uit de HSM alleen tijdelijk in memory mogen worden opgeslagen. Dit mag in een database maar na 3 weken zullen deze sleutels vernietigd dienen te worden. Indien er hierna nog gecommuniceerd dien te worden met de client zal er een re-keying proces plaats dienen te vinden.

[^1]: PKI-overheid OV bestaat niet meer, de opties zijn dus DV versus EV. DV is niet voldoende.

[^2]: Dus zonder al te veel database lookups – en liefst geheel zonder (ECDHE of HMAC check)

[^3]: <https://www.logius.nl/diensten/pkioverheid/aansluiten-als-tsp/pogramma-van-eisen>
