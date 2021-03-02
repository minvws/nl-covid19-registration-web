/// <reference types="cypress" />

context("Language Switching", () => {
    beforeEach(() => {
        cy.visit(`${Cypress.config().baseUrl}/`);
    });

    it("Check language switch", () => {
        cy.get("[data-cy=lang-nl]").click();
        cy.get("body").should("contain.text", "Inloggen op BRBA");

        cy.get("[data-cy=lang-en]").click();
        cy.get("body").should("contain.text", "Login to BRBA");

        cy.get("[data-cy=lang-nl]").click();
        cy.get("body").should("contain.text", "Inloggen op BRBA");
    });
});
