export function ucfirst(str) {
    if (!str) return "";
    return str.toLowerCase().charAt(0).toUpperCase() + str.slice(1);
}

export function ucwords(str) {
    return str.toLowerCase().replace(/\b\w/g, (char) => char.toUpperCase());
}
