import { group } from "k6";
import { createRegularUser } from "./utils/user";

if (!__ENV.BASE_URI) {
    throw new Error(
        "Base URI is not found. Please set in .env or through -e environment",
    );
}

export function k6_create_user() {
    group("create user", function () {
        createRegularUser();
    });
}
