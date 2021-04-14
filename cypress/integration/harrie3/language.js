/// <reference types="cypress" />

context("Language Switching", () => {
    beforeEach(() => {
        cy.visit(`${Cypress.config().baseUrl}/`);
    });

    it("Check language switch", () => {
        cy.get("[data-cy=lang-nl]").click();
        cy.get("body").should("contain.text", "Inloggen op");

        cy.get("[data-cy=lang-en]").click();
        cy.get("body").should("contain.text", "Login to");

        cy.get("[data-cy=lang-nl]").click();
        cy.get("body").should("contain.text", "Inloggen op");
    });
});
