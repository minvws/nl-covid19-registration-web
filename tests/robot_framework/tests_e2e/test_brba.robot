* Settings *
Resource        ../page_objects/general.resource
Force Tags      BRBA  E2E  vaccinations
Suite Setup     Suite Setup E2E Login   brba_acc
Suite Teardown  Close And Log Browser Console

* Test Cases *
Register new vaccination
    Given I login as user: brba_acc
    Get Text          //body  *=    Uitloggen       Error: Login failed!
    When I register a new vaccination
    Get Text  //body  *=   Bevestiging: Vaccinatie verzonden. Let op: er vindt nu gegevenscontrole plaats. U ontvangt een melding als een registratie niet verwerkt kan worden.
    ...  Error: No success message found for register new vaccination!
    And I check notifications
