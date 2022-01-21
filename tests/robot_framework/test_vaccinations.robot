* Settings *
Resource        page_objects/general.resource
Force Tags      BRBA    vaccinations
Suite Setup     BRBA Suite Setup Steps
Suite Teardown  BRBA Teardown Steps
Test Setup      Setup Browser
Test Teardown   Close Browser

* Test Cases *
Register new vaccination
    Given I login as user: user
    And I am logged in as: user
    When I register a new vaccination
    Then I see a confirmation message
    And I see a vaccination in db
    When I decrypt the CMS message
    Then I decrypt and validate all CMS values

# Regster new vaccination using CSV
