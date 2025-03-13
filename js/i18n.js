// NATIVE TRANSLATION/LOCALIZATION SCRIPT (i18n)

// Translation dict
const translations = {
    en: { // english
        classification: "Classification",
        about: "About",
        mode: "Mode",
        form_title: "Classification Form",
        form_info: "* If any of the next inputs were not performed or do not have data, leave them blank.",
        symptoms_label: "Symptoms:",
        xray_label: "X-Ray:",
        send_button: "Send"
    },
    es: { // español
        classification: "Clasificación",
        about: "Acerca de",
        mode: "Modo",
        form_title: "Formulario de Clasificación",
        form_info: "* Si alguno de los siguientes datos no se ha realizado o no hay información, déjalo en blanco.",
        symptoms_label: "Síntomas:",
        xray_label: "Radiografía:",
        send_button: "Enviar"
    }
};

/**
 * Main function that processes the translation of the page for each element
 * that can be translated with the "data-i18n" tag, saving it to localStorage
 * for future persistence between pages
 * @param {string} lang as the language from the dict 
 */
function translatePage(lang) {

    localStorage.setItem("lang", lang); // save config in localstorage

    document.getElementById("language-selector").value = lang; // we sync both language selectors
    document.getElementById("mobile-language-selector").value = lang;

    document.querySelectorAll("[data-i18n]").forEach(el => { // for each element we translate
        el.innerText = translations[lang][el.dataset.i18n];
    });
}

// Event listener for page loaded translating to the saved language in localstorage
document.addEventListener("DOMContentLoaded", () => {
    const lang = localStorage.getItem("lang") || "en";
    document.getElementById("language-selector").value = lang;
    translatePage(lang);
});

// Event listener for language selector toggle
document.getElementById("language-selector").addEventListener("change", function() {
    translatePage(this.value);
});
