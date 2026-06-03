export const filterLettersOnly = (text) => {
    if (!text) return '';
    return text.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑ\s]/g, '');
};