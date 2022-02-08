* Settings *
Resource        ../page_objects/general.resource
Force Tags      ZKVI    vaccinations    dossier
Suite Setup     Suite Setup Steps: ZKVI
Suite Teardown  BRBA Teardown Steps
Test Setup      Setup Browser
Test Teardown   Close Browser


* Test Cases *
Create a new dossier
    Given I login as user: user
    And I am logged in
    When I create a dossier
    Then I see the dossier_id

Register vaccination and link to dossier
    Given I login as user: user
    And I am logged in
    When I register vaccination and link to dossier
    Then I see a confirmation message

# Register new vaccination using CSV
