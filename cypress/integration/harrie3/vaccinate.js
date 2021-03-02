context("Vaccinate", () => {
    beforeEach(() => {
        cy.clearCookies();
    });

    it("Check vaccinations", () => {
        cy.create(
            "John doe",
            `user-${Cypress.randomPrefix(7)}@example.org`,
            "secret1234"
        );
    });
});
