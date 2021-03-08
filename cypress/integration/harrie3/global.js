context("Global tests", () => {
    it("Check if homepage redirects automatically to login", () => {
        cy.visit(`${Cypress.config().baseUrl}/`);
        cy.url().should("contain", `${Cypress.config().baseUrl}/login`);
    });

    it("Check if we get correct errors when on incorrect pages", () => {
        // Goto unknown page
        cy.visit(`${Cypress.config().baseUrl}/foo/bar`, {
            failOnStatusCode: false,
        });
        cy.get("#main").should("contain.text", "Foutcode");
        cy.get("#main").should("contain.text", "404");
        cy.get("#main").should("contain.text", "Pagina niet gevonden");

        // Check if there is a back link and click
        cy.get("[data-cy=back_link]").click();
        cy.url().should("contain", `${Cypress.config().baseUrl}/login`);
    });
});
