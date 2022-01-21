* Settings *
Resource        page_objects/general.resource
Force Tags      BRBA    users
Suite Setup     BRBA Suite Setup Steps
Suite Teardown  BRBA Teardown Steps
Test Setup      Setup Browser
Test Teardown   Close Browser


* Test Cases *
Admin user can create user
    Given I login as user: admin
    And I am logged in as: admin
    When I add user as admin
    Then I see user is added message
    And I see user in db: user3@email.com

New user can login
    When I login as user: new_user
    And I change my initial password
    Then I am logged in as: new_user

Admin can deactivate user
    Given I login as user: admin
    And I see active user: True
    When I deactivate user
    Then I see active user: False

Deactivated user cannot login
    When I login as user: new_user
    Then I see error message: Geen toegang

Admin can reactivate user
    Given I login as user: admin
    And I see active user: False
    When I deactivate user
    Then I see active user: True

Activated user can login
    When I login as user: new_user
    Then I am logged in as: new_user
