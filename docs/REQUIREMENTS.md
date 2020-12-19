# Concept:

Data opsturen vanuit de webbrowser naar backend.

Op de frontend veilig opslaan.

De afhandeling daarna valt nu niet in de scope.

## Eisen:
Paar velden met data met controle van soort inhoud
bijvoorbeeld datum, nummertje, serienummer en opmerkingen.

In de browser encrypten tegen de public key van de backend aan
waarbij de private key niet bekend is op de frontend en niet
in de webbrowser.

Op de frontend nogmaals encrypten met GPG naar een public key
van de backend. (private key van gpg niet te vinden op de frontend).
Gebruik hiervoor bij voorkeur libsodium seal boxes.

Opslaan in postgresQL. Metadata zoals welke userID dit deed
en wanneer dit binnengekomen is encrypten en opslaan in de database
met Xsalsa20, elk veld een unieke nonce/IV voor encryptie.
Gebruik hiervoor bij voorkeur libsodium secretbox.

encryptie key komt uit memory en staat niet in een file binnen het product.
(php.ini bijvoorbeeld mag wel)

Frontend: login met 2FA. Doel van het product mag op
geen enkele manier duidelijk zijn. Niet voor nu  en later
ook zo min mogelijk. Als login naam in QR code alleen het deel voor @.

2FA: eerst succesvolle login, daarna 2FA bevestigen, na
foute 2FA opnieuw inloggen.

Na meerdere (configureerbaar)

Verschillende user rollen, zodat later ook uit te breiden
is dat meer mensen andere dingen mogen.

Disk encryptie met luks.
