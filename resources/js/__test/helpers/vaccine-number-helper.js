export const createVaccineNumberElement = () => {
    const div = document.createElement("div");
    div.setAttribute("class", "hidden");
    div.setAttribute("data-vaccination-numbers-available", "0,1,2,3,4,5,6,7");
    div.setAttribute("data-vaccination-booster-numbers-available", "1,2,3");
    document.body.appendChild(div);
};
