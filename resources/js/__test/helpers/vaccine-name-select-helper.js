export const productFoo = "COVID-19 VACCIN PFIZER INJVLST 0,3ML";
export const lotNumberFoo = "EJ6795";
export const productBar = "Bar";
export const lotNumberBar = "666";

export const createVaccineNameSelect = () => {
    const select = document.createElement("select");
    const option1 = document.createElement("option");
    const option2 = document.createElement("option");
    select.setAttribute("id", "vaccine_name");
    option1.setAttribute("value", productFoo);
    option1.setAttribute("selected", "selected");
    option2.setAttribute("value", productBar);
    select.appendChild(option1);
    select.appendChild(option2);
    document.body.appendChild(select);
};
