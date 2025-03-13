// NATIVE TRANSLATION/LOCALIZATION SCRIPT (i18n)

// Translation dict
const translations = {
    en: { // english (technically not necessary as is already defined in hardcode but defined either way)
        
        classification: "Classification", // navbar
        about: "About",
        mode: "Mode",

        form_title: "Classification Form", // form
        form_info: "* If any of the next inputs were not performed or do not have data, leave them blank.",
        symptoms_label: "Symptoms:",
        ecg_label: "ECG / Holter Findings:",
        xray_label: "X-Ray:",
        eco_label: "Ecocardiography:",
        lvef_label: "LVEF (%):",
        mri_label: "Cardiac MRI:",
        send_button: "Send",
        

        what_is_this: "What is this?", // footer
        contact: "Contact"

    },
    es: { // español

        classification: "Clasificación",
        about: "Acerca de",
        mode: "Tema",

        form_title: "Formulario de Clasificación",
        form_info: "* Si alguno de los siguientes datos no se ha realizado o no hay información, déjalo en blanco.",
        symptoms_label: "Síntomas:",
        ecg_label: "Hallazgos en ECG / Holter:",
        xray_label: "Rayos-X:",
        eco_label: "Ecocardiografía:",
        lvef_label: "FEVI (%):",
        mri_label: "Resonancia magnética:",
        send_button: "Enviar",

        what_is_this: "¿Qué es esto?",
        contact: "Contacto"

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
