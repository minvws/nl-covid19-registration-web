context("Onboard new users", () => {
    beforeEach(() => {
        cy.clearCookies();
    });

    it("Onboard a new user", () => {
        // Add a new user
        // Available in the list?
    });

    it("Reset 2fa for user", () => {
        // reset 2fa for user
        //   try to login with old 2fa
        //   try to login with new 2fa
    });

    it("Deactivate user", () => {
        // deactive user
        //   Available in the inactive list?
        //   try to login
        // active user
        //   Available in the active list again?
        //   try to login
    });

    it("Reset password for user", () => {
        // reset password  (not sure how this works)
    });
});
