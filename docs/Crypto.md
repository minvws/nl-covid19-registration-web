# Cryptografie

## Gebruikte cryptografie / Security

In de basis wordt er:

* In de secure world een keypair aangemaakt voor EC encryptie
* Een keypair aangemaakt voor RSA encryptie
* een secret voor gebruik binnen harrie-3 en harrie-4 ten bate van database encryptie
* een secret voor gebruik binnen harrie-5 en harrie-6 ten bate van database encryptie

### Insecure world

#### harrie-3

door de webbrowser alle data die verzonden wordt encrypted tegen een EC public key aan.
Op de frontend (harrie-3) PHP wordt deze data tesamen met extra data (username / email)
ingepakt met de RSA public key.

Hiermee is de data op de frontend niet meer terug te vinden
en heeft de frontend nooit de inhoudelijke data met bijzondere
persoonsgegevens in leesbare vorm ontvangen.

Op de webserver voor harrie-3 is alleen TLS 1.2 met de beste ciphers en TLS 1.3
toegestaan.

#### harrie-4

Er is een apart proces (harrie-4) die de data ophaalt vanuit de database
waar harrie-3 deze encrypted en dubbel encrypted gegevens heeft opgeslagen.
Deze API kan alleen vanaf harrie-5 worden aangeroepen, identificatie gaat
met SSL client certificaat over TLS 1.3.
Ook kan harrie-4 notificaties ontvangen en deze klaarzetten voor gebruik en
tonen door harrie-3.

### Secure world

#### harrie-5

Op de secure world draait harrie-5. Deze haalt de gegevens op vanaf
harrie-4 met een client certificaat en verwerkt deze.
Deze service heeft dus toegang tot de private RSA en private-EC key.

Hier wordt de data gevalideerd op geldigheid en foutieve invoer.
Bij problemen wordt er een notificatie terug gestuurd via harrie-4
naar de registrant die op/in harrie-3 werkt.

#### harrie-6

Harry 6 heeft toegang tot de complete database en kan daar verwerking
(statistieken en andere vragen) op uitvoeren.

Gezien alle data in de database versleuteld is (zie toelichting)
is het niet mogelijk om in de database op velden te zoeken.
Daarom zal bij het opstarten een index van velden worden opgebouwd
en deze zal worden opgeslagen in een redis memory-only database.

### Techniek

#### Database encryptie: libsodium met secretbox

curve25519 keypair XSalsa20 stream cipher Poly1305 MAC
<https://libsodium.gitbook.io/doc/secret-key_cryptography/secretbox>

#### EC encryptie: libsodium sealed boxes

X25519 keypair XSalsa20 stream cipher Poly1305 MAC
<https://libsodium.gitbook.io/doc/public-key_cryptography/sealed_boxes>

#### RSA encryptie: Cryptographic Message Syntax AES-256-CBC S/MIME

met s/MIME: RSA 4096 bits keylength, AES256

#### TLS verbinding

TLS 1.2/1.3 EECDH+ECDSA+AESGCM:EECDH+aRSA+AESGCM:!SHA:!RC4:!aNULL:!eNULL:!LOW:!3DES:!MD5:!EXP:!PSK:!SRP:!DSS

#### Certificaat

Nu letsencrypt, bij oplevering PKI-Overheid EV.

#### HSM

Het is procestechnisch mogelijk om de RSA encryptie in de HSM te laten plaatsvinden.
Helaas lukt dit niet voor Q1 2021 met de libsodium keys indien er gekozen wordt voor een utimaco HSM.
