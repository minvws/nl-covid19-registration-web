Cypress.Commands.add("create", (username, email, password) => {
    cy.visit(`${Cypress.config().baseUrl}/`);

    cy.get("#email").type(Cypress.config().admin.email);
    cy.get("#password").type(Cypress.config().admin.password);
    cy.get("[data-cy=login_btn]").click();

    cy.get("#code").type(Cypress.totp(Cypress.config().admin.totp_code));
    cy.get("[data-cy=login_btn]").click();
    cy.get("h1").should("contain.text", "Registreer gebruiker");

    cy.get("#name").type(username);
    cy.get("#email").type(email);
    cy.get("[data-cy=register_btn]").click();

    cy.get(".bg-ro-groen-tint2 > .flex").should("exist");
    cy.get("body").should("contain", "Gebruiker geregistreerd");
    cy.get("[data-cy=showpwd_btn]").click();

    cy.get("#temp_pwd > p").invoke("text").as("temp_pwd");
    cy.get("[data-cy=2fa]")
        .invoke("attr", "data-2fa-token")
        .as("totp_token")
        .then(function () {
            console.log(this.temp_pwd);
            console.log(this.totp_token);
            cy.get("#code").type(Cypress.totp(this.totp_token));
            cy.get("[data-cy=activate_btn]").click();

            cy.get(".bg-ro-groen-tint2 > .flex").should("exist");
            cy.get("body").should(
                "contain",
                "Gebruiker is toegevoegd en geactiveerd"
            );

            cy.login(email, this.temp_pwd, this.totp_token);
            cy.get("body").contains("Account activeren");

            cy.get("#current_password").type(this.temp_pwd);
            cy.get("#password").type(password);
            cy.get("#password_confirmation").type(password);
            cy.get("[data-cy=save_btn]").click();
        });
});

Cypress.Commands.add("login", (email, password, totp) => {
    cy.logout();

    cy.visit(`${Cypress.config().baseUrl}/`);

    cy.get("#email").type(email);
    cy.get("#password").type(password);
    cy.get("[data-cy=login_btn]").click();

    cy.get("#code").type(Cypress.totp(totp));
    cy.get("[data-cy=login_btn]").click();
});

Cypress.Commands.add("logout", () => {
    cy.clearCookies();
});
