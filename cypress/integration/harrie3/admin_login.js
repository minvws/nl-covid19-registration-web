context("Admin login", () => {
    before(() => {
        cy.clearCookies();
    });

    beforeEach(() => {
        Cypress.Cookies.preserveOnce("brba_session", "XSRF-TOKEN");
    });

    it("Check if false user/password does not work", () => {
        cy.visit(`${Cypress.config().baseUrl}/`);

        cy.get("#email").type("doesnotexist@example.org");
        cy.get("#password").type("incorrect-password");
        cy.get("[data-cy=login_btn]").click();
        cy.get("li").should(
            "contain.text",
            "Deze combinatie van e-mailadres en wachtwoord is niet geldig"
        );
    });

    it("Check if false password does not work", () => {
        cy.visit(`${Cypress.config().baseUrl}/`);

        cy.get("#email").type(Cypress.config().admin.email);
        cy.get("#password").type("incorrect-password");
        cy.get("[data-cy=login_btn]").click();
        cy.get("li").should(
            "contain.text",
            "Deze combinatie van e-mailadres en wachtwoord is niet geldig"
        );
    });

    it("Check if correct user/password works", () => {
        cy.visit(`${Cypress.config().baseUrl}/`);

        cy.get("#email").type(Cypress.config().admin.email);
        cy.get("#password").type(Cypress.config().admin.password);
        cy.get("[data-cy=login_btn]").click();

        cy.get(".ro-label").should("contain.text", "Authenticatiecode");
        cy.get("#code").type("112233");
        cy.get("[data-cy=login_btn]").click();
        cy.get("li").should(
            "contain.text",
            "De opgegeven tweefactorauthenticatiecode was ongeldig"
        );

        cy.get("#email").type(Cypress.config().admin.email);
        cy.get("#password").type(Cypress.config().admin.password);
        cy.get("[data-cy=login_btn]").click();

        cy.get("#code").type(Cypress.totp(Cypress.config().admin.totp_code));
        cy.get("[data-cy=login_btn]").click();
        cy.get("h1").should("contain.text", "Registreer gebruiker");
    });

    it("Visit profile", () => {
        cy.visit(`${Cypress.config().baseUrl}/user/profile`);
        cy.get("body").should("contain.text", "Profiel");
        cy.get("body").should("contain.text", "Wachtwoord aanpassen");
    });

    it("Logging out", () => {
        cy.get('[data-cy="logout_btn"]').click();
        cy.url().should("contain", `${Cypress.config().baseUrl}/login`);
    });
});
