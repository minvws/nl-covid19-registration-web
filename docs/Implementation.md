# Harrie-3 aka Branie

## Configuratie 

Configuratie staat in `.env` bestand of wordt via Apache Environment Variables verzorgd.

Product eigen configuratie parameters:
```dotenv

PUBKEY_CLIENT=          # X25519 public key (string)
RECIPIENT_CERTIFICATES=  # X509 certificates recipients (full path to files, seperated by comma , )

# OPTIONAL CONFIGURATION PARAMETERS

IDLE_TIMEOUT=7200       # Logout session after two hours
IDLE_COUNTDOWN=30       # Notify about logging out for 30 seconds
IDLE_TIMER=300          # Start checking for notification after 5 minutes idle
IDLE_POLLING=30         # Poll for notifications every 30 seconds

CERTIFICATE_YUBI_TEST=       # X509 certificate unit testing (file)
KEY_YUBI_TEST=               # RSA private key (file)

CERTIFICATE_HSM_TEST=       # X509 certificate unit testing (file)
KEY_HSM_TEST=               # RSA private key (file)
```

## Gebruiker types

Er staat momenteel een boolean veld op `User` genaamd `is_admin`.
Voor de toekomst kan aan gebruik van `Roles` en `Teams` gedacht worden, voor fijnmazigere ACL.

### Gebruiker type registrant

Dit is de beoogde eindgebruikers groep. 
Zij voeren registratie van de vaccinatie in.

Huidige velden: 
* bsn, Burger Service Nummer.
* serial, Vaccin batch nummer.
* location, GGD / Huisarts etc.
* note, vrij veld voor eventuele notities.

### Gebruiker type administrateur

Dit gebruiker type kan *alleen* nieuwe registranten aanmaken.

Eerste invoer is `name` en `email`, hierna wordt direct een automatisch gegenereerd wachtwoord uitgeprint.
Op het tweede scherm wordt een QR-code getoond, die wordt door registrant gescanned, waarna deze de code voorleest en administrateur deze invoert ter controle. 
Deze QR-code bevat niet zoals gebruikelijk de volledige login (email), echter slechts het stuk voor het apenstaartje.

Zie: de functie `twoFactorQrCodeUrl` in `app/Models/User.php`.
 
### Beveiliging voorkant

De site heeft een niet aan doel te herleiden voorpagina. Momenteel is dat een placeholder voor een toekomstige bananen webshop.
De site gebruikt **geen** externe assets zoals fonts, css of javascript bibliotheken via een CDN.

Via `config/routes.php` is een aantal paden gedefinieerd die daardoor ook niet direct aan doel te herleiden zijn.

Het inlog scherm bevat geen informatie omtrent doel applicatie, gebruikt geen javascript, maar wel de algehele applicatie css. wel kan er een cookie gezet worden en worden login-gegevens door autocomplete metadata in browser van eindgebruiker opgeslagen.
Dit is veiliger dan de eindgebruiker te forceren het wachtwoord ergens op te schrijven. Eindgebruiker kan zelf geen wachtwoord kiezen of aanpassen binnen de applicatie.
Na een tweefactorauthenticatiecode ingevoerd te hebben is de gebruiker ingelogd.
Pas daarna wordt ook javascript code aan de browser verstrekt.

Zie: `routes/web.php` en `app/Http/Controllers/AssetController.php`.

De routing middleware bevat naast de standaard `auth:sanctum` en `verified` ook twee eigen stukjes middleware, `2fa` en `onboarded`.

`app/Http/Middleware/Requires2FA.php` zorgt er voor dat gebruikers zonder `two_factor_secret` geen toegang hebben.
`app/Http/Middleware/Onboarded.php` zorgt er voor dat gebruikers zonder `onboarded` vinkje geen toegang hebben.

Daarnaast zijn er nog twee stuks middleware voor de vaccinations route is dat `app/Http/Middleware/NoAdmins.php`, registranten hebben wel toegang, administranten niet.
En omgekeerd voor het invoeren van registrant gebruikers is alleen toegang voor administranten beschikbaar via `app/Http/Middleware/AdminsOnly.php`.

#### Formulier beveiliging middels X25519, XSalsa20-Poly1305

Het registratie formulier `resources/views/vaccinations/create.blade.php` plaatst de in de environment doorgegeven public key in een (hidden) input veld.
Wanneer registrant op de [Registreer] knop drukt, wordt de data gevalideerd op onder andere valide bsn (elfproef).

Zie: `resources/js/app.js`

Hierna worden alle data velden middels `sodium.crypto_box_seal` ge-encrypt met de boven genoemde public key.
Het formulier wordt verzonden naar de server.

#### Verwerking registratie

De server controleert `app/Http/Requests/VaccinationStoreRequest.php` of de encrypted velden een valide base64 bevatten `app/Rules/Base64.php` en of de teruggezonden public key overeen komt met de in het formulier verzonden key `app/Rules/Pubkey.php`.

De formulier velden worden samen met de email van registrant en datum+tijd in een JSON object gestopt.
```json
{
    "bsn": "bsn",
    "serial":  "batchnummer",
    "note": "notitie",
    "location": "locatie",
    "registrant":  "email adres",
    "datetime": "ISO8601"
}
```
Deze data wordt vervolgens met Cryptographic Message Syntax AES-256-CBC versleuteld aan de hand van het in configuratie ingestelde certificaat.

De op bovenstaande manier gevulde `app/Models/Vaccination.php` wordt met fingerprints van de publieke sleutels "blind" opgeslagen in de PostgreSQL database. Dit doordat de applicatie slechts schrijfrechten op die tabel heeft.

#### Notificaties

Wanneer er door Harrie-4 in de `user_notifications` tabel wordt geschreven met een aan gebruiker gekoppelde notificatie kan er direct na registratie of na enige idle tijd een notificatie getoond worden.
Er is een simpel endpoint voor notificaties, de `poll` functie in  `app/Http/Controllers/NotificationController.php` die door de poll functie van `resources/js/app.js` wordt uitgelezen om te zien of er ongelezen notificaties zijn.

Wanneer de gebruiker naar de notificaties pagina gaat, kan deze de notificatie na nemen van benodigde handelingen als gelezen markeren.
Bij het opslaan `app/Http/Livewire/NotificationReadForm.php` wordt gevalideerd dat de gebruiker ook de beoogde lezer is `app/Actions/ValidateUserRead.php` om te voorkomen dat een gebruiker andermans berichten als gelezen kan markeren.

### Code kwaliteit en testing

Voor unit en feature tests wordt gebruik gemaakt van https://phpunit.de/
dit kan stand-alone of via de https://pestphp.com/ wrapper gebruikt worden.

Static analysis met PHPStan op level 8 (hoogste) https://phpstan.org/user-guide/rule-levels

En via Psalm https://psalm.dev/
