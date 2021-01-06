export const getXSRFToken = () => {
    const matches = document.cookie.match(/XSRF-TOKEN=(.+?)(;|$|\s)/);
    return matches ? decodeURIComponent(matches[1]) : undefined;
};

export const getFormData = (formElement) => {
    const data = {};
    for (const [key, value] of new FormData(formElement).entries()) {
        data[key] = value;
    }
    return data;
};

export const chunkArray = (array, chunkSize) => {
    if (array.length <= chunkSize) {
        return [array];
    }

    return [
        array.slice(0, chunkSize),
        ...chunkArray(array.slice(chunkSize), chunkSize),
    ];
};
