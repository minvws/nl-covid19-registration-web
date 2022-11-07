* Settings *
Resource        ../page_objects/general.resource
Force Tags      CI  RabbitMQ
Suite Setup     RabbitMQ Setup Steps
Suite Teardown  Close All Rabbitmq Connections
Test Setup      Setup Browser
Test Teardown   Close Browser

* Test Cases *
01.Login and check RabbitMQ after successful user login
    Given I add queue to RabbitMQ       user_login
    And I login as user: admin
    Then I see messages in RabbitMQ     user_login
    And I validate RabbitMQ Message     rabbit_schema_loginsuccess.json

01b.Login and check RabbitMQ after failed user login
    Given I add queue to RabbitMQ       user_login
    I fail login: admin
    Then I see messages in RabbitMQ     user_login
    And I validate RabbitMQ Message     rabbit_schema_loginfail.json

03.Login and check RabbitMQ after inactive user login
    Given I login as user: admin
    And I add user as admin
    And I see active user: True
    When I deactivate user
    Then I see active user: False
    Sleep  2s
    And I login as user: new_user
    And I add queue to RabbitMQ         user_login
    And I change my initial password
    Then I see messages in RabbitMQ     user_login  2
    And I validate RabbitMQ Message     rabbit_schema_inactive_user.json

08.Login and check RabbitMQ after creating vaccination
    Given I add queue to RabbitMQ       vaccination_create
    And I login as user: admin
    And I register a new vaccination
    Then I see messages in RabbitMQ     vaccination_create
    And I validate RabbitMQ Message     rabbit_schema_vaccination_create.json

09.Login and check RabbitMQ after creating new account
    Given I add queue to RabbitMQ       account_create
    And I login as user: admin
    And I add user as admin             user5@email.com
    Then I see messages in RabbitMQ     account_create
    And I validate RabbitMQ Message     rabbit_schema_account_create.json

10.Login and check RabbitMQ after successful user login without active admin
    Given I add queue to RabbitMQ       user_login
    And I login as user: admin
    Then I see messages in RabbitMQ     user_login
    And I validate RabbitMQ Message     rabbit_schema_loginwithoutactiveadmin.json

07.Login and check RabbitMQ after change password
    Given I add queue to RabbitMQ       password_change
    And I login as user: admin
    And I change password
    Then I see messages in RabbitMQ     password_change
    And I validate RabbitMQ Message     rabbit_schema_passwordchange.json

