// NATIVE TRANSLATION/LOCALIZATION SCRIPT (i18n)

// Translation dict
const translations = {
    en: { // english (technically not necessary as is already defined in hardcode but defined either way)
        
        classification: "Classification", // navbar
        about: "About",
        mode: "Mode",

        form_title: "Classification Form", // form
        form_info: "Note: Most of the following inputs are not required, so if they were not performed or there is no data available, you can leave them blank. However, keep in mind that assumptions will be made for the classifications in certain scenarios if not enough information is provided. Check the 'About' page for further details.",
        required_text: "* This field is required.",
        symptoms_label: "Symptoms:",
        nyha_label: "NYHA:",
        ecg_label: "ECG / Holter Findings:",
        xray_label: "X-Ray:",
        eco_label: "Ecocardiography:",
        lvef_label: "LVEF (%):",
        mri_label: "Cardiac MRI:",
        no_symptoms: "No symptoms",
        dizziness: "Dizziness",
        syncope: "Syncope",
        palpitations: "Palpitations",
        peripheral_edema: "Peripheral edema (CHF)",
        wheezing: "Wheezing (CHF)",
        fatigue: "Fatigue (CHF)",
        abdominal_distention: "Abdominal distention (CHF)",
        weight_gain: "Weight gain (CHF)",
        dyspnea: "Dyspnea (CHF)",
        chest_pain: "Chest pain",
        nyha1: "Without any restrictions for physical activity.",
        nyha2: "Light restriction/s for physical activity.",
        nyha3: "Heavy restriction/s for physical activity.",
        nyha4: "Total inability to maintain physical activity of any kind.",
        normal_sinus: "Normal sinus rythm", 
        heart_rate_40: "Heart rate < 40 bpm",
        sinus_node_dysfunction: "Sinus node dysfunction",
        atrial_fibrillation: "Atrial fibrillation",
        extrasystoles: "Polymorphic/repetitive ventricular extrasystoles",
        nsvt: "Non-sustained ventricular tachycardia (NSVT)",
        svt: "Sustained ventricular tachycardia (SVT)",
        avb_2nd: "Complete/2nd degree atrioventricular block (AVB)",
        rbbb: "Complete right bundle branch block (RBBB)",
        lbbb: "Left bundle branch block (LBBB)",
        stt_changes: "ST-T changes",
        electrically_inactive_zones: "Electrically inactive zones",
        sinus_bradycardia: "Sinus bradycardia",
        avb_1st: "1st degree atrioventicular block (AVB)",
        irbb: "Incomplete right bundle branch block (IRBB)",
        lafb: "Upper anterior fascicular block (LAFB)",
        non_stt_changes: "Non-specific ST-T changes",
        low_voltage: "Low voltage",
        select_opt: "-- select an option --",
        select_xray_normal: "Normal",
        select_xray_cardiomegaly: "Mild/Moderate Cardiomegaly",
        select_eco_normal: "Normal",
        select_eco_abnormal: "Abnormal",
        select_mri_normal: "Normal",
        select_mri_fibrosis: "Myocardial fibrosis",
        send_button: "Send",
        

        what_is_this: "What is this?", // footer
        contact: "Contact:",

        about_desc: "Here you will find all the information you need before proceeding to use this app.",
        about_sec_1: "What is this app for?",
        about1: "Chagas Harmonization Tool is an application designed to standardize clinical data for Chagas disease by converting various healthcare inputs into classifications based on Kuschnir, the 2nd Brazilian Consensus, the Latin American Guidelines, and the SBC Guidelines. It streamlines medical interpretation and ensures consistency across different classification systems.",
        about_sec_2: "References and external links",
        about2: "Learn more about Chagas disease:",
        about_sec_3: "Classification assumptions",
        about3: "In the absence of a standardized consensus for several classification scenarios, certain inputs have been interpreted or assumed at our discretion. Below is a list of the assumptions made.",

        unexpected: "Something unexpected ocurred while classifiyng data. Please try again.", // results
        results_title: "Results",
        results_classification: "Classification",
        results_value: "Value",
        cannot_determine: "Cannot determine which classification based on the retrieved inputs.",
        min_kuschnir: "The minimum criteria to classify was not met. Please, enter at least data for Symptoms and ECG or X-Ray.",
        min_others: "The minimum criteria to classify was not met. Please, enter at least data for Symptoms and ECG.",
        assumptions: "As not enough information has been given to fully classify, assumptions has been taken. Learn more in the 'About' page.",
        taking_in_account: "Taking in account:"


    },
    es: { // español

        classification: "Clasificación",
        about: "Acerca de",
        mode: "Tema",

        form_title: "Formulario de Clasificación",
        form_info: "Nota: La mayoría de los siguientes campos no son obligatorios, así que si no se han realizado o no hay datos disponibles, puedes dejarlos en blanco. Sin embargo, ten en cuenta que se harán suposiciones de criterio para las clasificaciones en ciertos casos si no se proporciona suficiente información. Consulta la página 'Acerca de' para más detalles.",
        required_text: "* Este campo es obligatorio.",
        symptoms_label: "Síntomas:",
        nyha_label: "Clasificación NYHA:",
        ecg_label: "Hallazgos en ECG / Holter:",
        xray_label: "Rayos-X:",
        eco_label: "Ecocardiografía:",
        lvef_label: "FEVI (%):",
        mri_label: "Resonancia magnética:",
        no_symptoms: "Sin síntomas",
        dizziness: "Mareo/s",
        syncope: "Síncope",
        palpitations: "Palpitaciones",
        peripheral_edema: "Edema periférico (IC)",
        wheezing: "Sibilancias (IC)",
        fatigue: "Fatiga (IC)",
        abdominal_distention: "Distensión abdominal (IC)",
        weight_gain: "Incremento de peso corporal (IC)",
        dyspnea: "Dísnea (IC)",
        chest_pain: "Dolor de pecho",
        nyha1: "Sin limitaciones para la realización de actividad física.",
        nyha2: "Limitaciones leves para la realización de actividad física.",
        nyha3: "Limitaciones grandes para la realización de actividad física.",
        nyha4: "Incapacidad total para la realización de actividad física de cualquier tipo.",
        normal_sinus: "Ritmo sinusal normal", 
        heart_rate_40: "Frecuencia cardíaca < 40 lpm",
        sinus_node_dysfunction: "Disfunción del nodo sinusal",
        atrial_fibrillation: "Fibrilación auricular",
        extrasystoles: "Extrasístoles ventriculares polimórficas/repetitivas",
        nsvt: "Taquicardia ventricular no sostenida (TVNS)",
        svt: "Taquicardia ventricular sostenida (TVS)",
        avb_2nd: "Bloqueo auriculoventricular completo/de segundo grado",
        rbbb: "Bloqueo completo de rama derecha (BCRD)",
        lbbb: "Bloqueo de rama izquierda (BRI)",
        stt_changes: "Cambios en el segmento ST/onda T",
        electrically_inactive_zones: "Zonas eléctricamente inactivas",
        sinus_bradycardia: "Bradicardia sinusal",
        avb_1st: "Bloqueo auriculoventricular de primer grado",
        irbb: "Bloqueo incompleto de rama derecha (BIRD)",
        lafb: "Bloqueo fascicular anterior izquierdo (BFAI)",
        non_stt_changes: "Cambios no específicos en el segmento ST/onda T",
        low_voltage: "Bajo voltaje",
        select_opt: "-- selecciona una opción --",
        select_xray_normal: "Normal",
        select_xray_cardiomegaly: "Cardiomegalia Leve/Moderada",
        select_eco_normal: "Normal",
        select_eco_abnormal: "Anormal/Alterado",
        select_mri_normal: "Normal",
        select_mri_fibrosis: "Fibrosis miocárdica",
        send_button: "Enviar",

        what_is_this: "¿Qué es esto?",
        contact: "Contacto:",

        about_desc: "Aquí encontrarás toda la información que necesitas para empezar a usar la aplicación.",
        about_sec_1: "¿Para qué sirve esta aplicación?",
        about1: "Chagas Harmonization Tool (Herramienta de Armonización de Chagas) es una aplicación diseñada para estandarizar datos clínicos de la enfermedad de Chagas, convirtiendo diversos inputs sanitarios en clasificaciones según Kuschnir, el 2° Consenso Brasileño, las Guías Latinoamericanas y las Guías de la SBC. Optimiza la interpretación médica y garantiza coherencia entre distintos sistemas de clasificación.",
        about_sec_2: "Referencias y enlaces externos",
        about2: "Aprende más sobre la enfermedad de Chagas:",
        about_sec_3: "Criterios asumidos para la clasificación",
        about3: "Ante la ausencia de un consenso estandarizado para varios escenarios de clasificación, ciertos datos de entrada han sido interpretados o asumidos a nuestra discreción. A continuación se presenta una lista de las suposiciones realizadas.",

        unexpected: "Ha ocurrido un error inesperado mientras se clasificaban los datos. Por favor, inténtalo de nuevo.", 
        results_title: "Resultados",
        results_classification: "Clasificación",
        results_value: "Valor",
        cannot_determine: "No se ha podido determinar el valor basándonos en los datos recibidos.",
        min_kuschnir: "Los criterios mínimos de clasificación no se han cumplido. Por favor, introduce datos mínimo para los Síntomas y ECG o Rayos-X.",
        min_others: "Los criterios mínimos de clasificación no se han cumplido. Por favor, introduce datos mínimo para los Síntomas y ECG.",
        assumptions: "No se ha introducido suficiente información para clasificar correctamente, así que se han asumido ciertos criterios. Consulta la página 'Acerca de' para saber como funciona.",
        taking_in_account: "Teniendo en cuenta:"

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
