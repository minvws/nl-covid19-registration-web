import { initForms } from "./forms";

document.addEventListener("DOMContentLoaded", () => {
    initForms();

    const print = document.querySelector("#print");
    if (print) {
        window.print();
    }
});
