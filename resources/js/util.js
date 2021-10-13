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

/**
 * Ensure `fn` gets called only once for repeated calls, `delayMs` after the last call, with the last call's arguments.
 * @param {Function} fn
 * @param {number|undefined} delayMs
 */
export function debounce(fn, delayMs = 50) {
    let timeout;
    return (...args) => {
        clearTimeout(timeout);
        timeout = setTimeout(() => {
            fn.apply(this, args);
        }, delayMs);
    };
}

/**
 * @param {string} input
 * @return {string}
 */
export const invertCase = (input) => {
    let result = "";
    for (const char of input) {
        const uppercased = char.toUpperCase();
        result += char == uppercased ? char.toLowerCase() : uppercased;
    }
    return result;
};

export const disableCheckbox = (checkbox, disable = true) => {
    checkbox.disabled = disable;

    if (disable === true) {
        checkbox.checked = false;
    }
};
