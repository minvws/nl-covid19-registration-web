export const getXSRFToken = () => {
    const matches = document.cookie.match(/XSRF-TOKEN=(.+?)(;|$|\s)/);
    return matches ? decodeURIComponent(matches[1]) : undefined;
};
