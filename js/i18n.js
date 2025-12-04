// NATIVE TRANSLATION/LOCALIZATION SCRIPT (i18n)

// Translation dict
const translations = {
    en: { // english (technically not necessary as is already defined in hardcode but defined either way)
        
        classification: "CLASSIFICATION", // navbar
        about: "ABOUT",
        mode: "Mode",

        popup_message: "This site only uses cookies that are necessary to its correct functionality. Learn more by clicking 'Cookies Policy'.", // cookie popup
        popup_button: "Understood!",
        cookies_popup: "Cookies Policy",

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
        nyha1: "No limitation of physical activity. Ordinary physical activity does not cause undue fatigue, palpitation or shortness of breath.",
        nyha2: "Slight limitation of physical activity. Comfortable at rest. Ordinary physical activity results in fatigue, palpitation, shortness of breath or chest pain.",
        nyha3: "Marked limitation of physical activity. Comfortable at rest. Less than ordinary activity causes fatigue, palpitation, shortness of breath or chest pain.",
        nyha4: "Symptoms of heart failure at rest. Any physical activity causes further discomfort.",
        normal_sinus: "Normal sinus rythm", 
        sinus_brad: "Sinus bradycardia (Heart rate > 40 bpm)",
        heart_rate_40: "Heart rate < 40 bpm",
        sinus_node: "Sinus node dysfunction",
        sinus_arrhythmia: "Sinus arrhythmia (non-respiratory)",
        sinus_tachycardia: "Sinus tachycardia",
        migratory_atrial: "Migratory atrial pacemaker",
        af_flutter: "AF: Atrial fibrillation / Flutter",
        pacemaker: "Pacemaker rhythm",
        ves: "VES: Isolated monomorphic ventricular extrasystoles",
        cva: "Ventricular arrhythmias (polymorphic or repetitive ventricular extrasystoles, nonsustained or sustained ventricular tachycardia, ventricular fibrillation)",
        first_degree_avb: "AVB: First degree atrioventricular block",
        irbb: "IRBB: Incomplete right bundle branch block",
        lafb: "LAFB: Upper anterior fascicular block",
        other_avb: "Complete or 2nd degree AVB",
        bbb: "Complete right/left bundle branch block",
        st_t_changes: "Non-specific ST-T changes",  
        t_changes: "Primary T wave changes",
        low_voltage: "Low voltage",
        inactive_areas: "Electrically inactive zones",
        select_opt: "-- select an option --",
        select_xray_normal: "Normal",
        select_xray_cardiomegaly: "Mild/Moderate Cardiomegaly",
        select_eco_normal: "Normal",
        select_eco_abnormal: "Abnormal",
        select_mri_normal: "Normal",
        select_mri_fibrosis: "Myocardial fibrosis",
        send_button: "Classify",
        

        legal: "LEGAL NOTE", // footer
        cookies: "COOKIE POLICY", 
        privacy: "PRIVACY POLICY",

        about_desc: "Here you will find all the information you need before proceeding to use this app.",
        about_sec_1: "What is this app for?",
        about1: "Chagas Harmonization Tool is an application designed to tackle the previously-mentioned problem by trying to unify a way of entering clinical data in a form-like page to get the results of the Kuschnir, 2nd Brazilian Consenus, Latin-American and SBC Guidelines classifications at the same time and compare the results.",
        about1_2: "To use the app properly, complete the form as described in the 'Classification' page with the inputs you want and then click on the 'Send' button, highlighted in orange at the bottom of the page.",
        about_sec_2: "References and external links",
        about2: "Learn more about Chagas disease:",
        about_sec_3: "Classification assumptions",
        about3: "In the absence of a standardized consensus for several classification scenarios, we have assumed and interpreted various things using the most objective criteria possible. Below, you can see a list of what was assumed (in general and for each classification):",
        kuschnir_li: "We assumed a '0' classification doesn't require a 'normal' X-Ray input if both Symptoms and ECG don't have altered values.",
        kuschnir_classification: "Kuschnir classification:",
        brazilian_li: "A new classification value not originally present in the classification table was added for cases of no affectation, '0'. We assumed that in a case of 'C' value, it is not required to input Chagas suggestive ECG findings. We also assumed that, in a case of normal inputs but CHF Symptoms its value will be treated as a '0'.",
        brazilian_classification: "2nd Brazilian Consensus classification:",
        la_li: "LVEF values 'normal' and 'reduced' are not strictally defined. We assumed a 45% threshold for normality. We also assumed that, in a 'C' value case, it is not mandatory to enter data for ECG findings or Ecocardio and that in a case of normal inputs but CHF Symptoms its value will be treated as an 'A'.",
        la_classification: "Latin-American classification:",
        sbc_li: "We assumed a 'B2' classification value requires a 'normal' input on X-Ray. In cases of no affectation, if the LVEF input is lower than 55%, it will be treated as a 'B2'. Also, in a 'B2' or 'B1' case it is not mandatory to enter data for a normal X-Ray.",
        sbc_classification: "SBC classification:",
        about_sec_4: "What is the Chagas disease?",
        about4: "Chagas disease is a tropical parasitic illness caused by 'Trypanosoma cruzi', usually spread by triatomine bugs, endemic of South-American regions. It often starts with mild symptoms or mostly unnoticed but, if untreated, it can become a chronic disease developing serious heart or digestive problems.",
        about4_2: "Chagas disease is one of the many NTDs (Neglected Tropical Diseases) and faces a big problem in the form of not having a well-established general or global consensus for the diagnose and classification of chronic patients severity levels.",
        about4_3: "These issues, as well as the different classification systems we currently dispose of are covered and expanded further in this journal:",

        cookie_policy: "Cookie Policy",
        wip: "Work in progress!",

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

        classification: "CLASIFICACIÓN",
        about: "ACERCA DE",
        mode: "Tema",
 
        popup_message: "Esta página sólo usa cookies obligatorias para su correcta funcionalidad. Haz click en 'Política de Cookies' si quieres saber más.", // cookie popup
        popup_button: "¡Entendido!",
        cookies_popup: "Política de Cookies",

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
        nyha1: "Sin limitación de la actividad física. La actividad física habitual no causa fatiga excesiva, palpitaciones ni dificultad para respirar.",
        nyha2: "Ligera limitación de la actividad física. Cómodo en reposo, pero la actividad ordinaria provoca síntomas.",
        nyha3: "Limitación marcada de la actividad física. Cómodo en reposo, pero actividades menores a las habituales causan síntomas.",
        nyha4: "Incapacidad para realizar cualquier actividad física sin síntomas. Síntomas presentes incluso en reposo.",
        normal_sinus: "Ritmo sinusal normal", 
        sinus_brad: "Bradicardia sinusal (Frecuencia cardíaca > 40 lpm)",
        heart_rate_40: "Frecuencia cardíaca < 40 lpm",
        sinus_node: "Disfunción del nodo sinusal",
        sinus_arrhythmia: "Arritmia sinusal (no respiratoria)",
        sinus_tachycardia: "Taquicardia sinusal",
        migratory_atrial: "Marcapasos auricular migratorio",
        af_flutter: "FA: Fibrilación auricular / Flutter auricular",
        pacemaker: "Ritmo de marcapasos",
        ves: "ESV: Extrasístoles ventriculares monomórficas aisladas",
        cva: "Arritmias ventriculares (extrasístoles ventriculares polimórficas o repetitivas, taquicardia ventricular no sostenida o sostenida, fibrilación ventricular)",
        first_degree_avb: "BAV: Bloqueo auriculoventricular de primer grado",
        irbb: "BIRD: Bloqueo incompleto de la rama derecha",
        lafb: "Hemibloqueo anterior de rama izquierda",
        other_avb: "BAV completo o de 2º grado",
        bbb: "Bloqueo completo de rama derecha y/o izquierda",
        st_t_changes: "Cambios inespecíficos en el segmento ST-T",  
        t_changes: "Cambios primarios en la onda T",
        low_voltage: "Voltajes bajos",
        inactive_areas: "Zonas eléctricamente inactivas",
        select_opt: "-- selecciona una opción --",
        select_xray_normal: "Normal",
        select_xray_cardiomegaly: "Cardiomegalia Leve/Moderada",
        select_eco_normal: "Normal",
        select_eco_abnormal: "Anormal/Alterado",
        select_mri_normal: "Normal",
        select_mri_fibrosis: "Fibrosis miocárdica",
        send_button: "Clasificar",

        legal: "AVISO LEGAL", // footer
        cookies: "POLÍTICA DE COOKIES", 
        privacy: "POLÍTICA DE PRIVACIDAD",

        about_desc: "Aquí encontrarás toda la información que necesitas para empezar a usar la aplicación.",
        about_sec_1: "¿Para qué sirve esta aplicación?",
        about1: "Chagas Harmonization Tool (Herramienta de Armonización de Chagas) es una aplicación diseñada para abordar el problema mencionado anteriormente, intentando unificar la forma en que se introducen los datos clínicos a través de una interfaz similar a un formulario, con el fin de obtener simultáneamente los resultados de las clasificaciones de Kuschnir, 2nd Brazilian Consensus, Latin-American y SBC Guidelines, y poder compararlos.",
        about1_2: "Para usar la app como es debido, completa el formulario como se describe en la página 'Clasificación' con los datos que quieras y entonces haz click en el botón de 'Enviar', de color naranja abajo del todo del mismo.",
        about_sec_2: "Referencias y enlaces externos",
        about2: "Aprende más sobre la enfermedad de Chagas:",
        about_sec_3: "Criterios asumidos para la clasificación",
        about3: "Ante la ausencia de un consenso estandarizado para varios escenarios de las clasificaciones, hemos asumido e interpretado varias cosas bajo el criterio más objetivo posible. A continuación puedes ver una lista de lo asumido (en general y para cada clasificación):",
        kuschnir_li: "Hemos asumido que un valor de '0' no necesita un input 'normal' de Rayos-X si tanto los Síntomas como el ECG no tienen alteraciones.",
        kuschnir_classification: "Clasificación Kuschnir: ",
        brazilian_li: "Se ha añadido un valor nuevo de clasificación no presente originalmente en la tabla, valor '0' para casos sin afectación. Hemos asumido que para que un caso 'C' no es necesario introducir valores de hallazgos chagásicos en el ECG. A parte, en un caso de entrada de datos normales con Síntomas de ICC su estadío se valorará como '0'.",
        brazilian_classification: "Clasificación 2nd Brazilian Consensus:",
        la_li: "Los valores de la FEVI 'normal' y 'reduced' no se definen de forma específica. Hemos asumido un corte del 45% para la normalidad. Hemos asumido también que en un caso 'C', no será obligatorio introducir datos para el ECG o la Ecocardio. A parte, en un caso de entrada de datos normales con Síntomas de ICC su estadío se valorará como 'A'.",
        la_classification: "Clasificación Latin-American:",
        sbc_li: "En un caso de clasificación 'B2', hemos asumido la necesidad de indicar 'normal' en el campo de Rayos-X. En casos sin afectación con una FEVI menor a 55%, se valorará como 'B2'. A parte, en un caso 'B1' o 'B2' no será necesario introducir datos para Rayos X normales.",
        sbc_classification: "Clasificación SBC:",
        about_sec_4: "¿Qué es la enfermedad de Chagas?",
        about4: "La enfermedad de Chagas es una afección parasitaria tropical causada por 'Trypanosoma cruzi' que normalmente se transmite por chinches endémicos de regiones sudamericanas. Suele comenzar con síntomas leves o pasa mayormente desapercibida, pero si no se trata, puede convertirse en una enfermedad crónica que desarrolla problemas graves en el corazón o el sistema digestivo.",
        about4_2: "La enfermedad de Chagas es una de las muchas Enfermedades Tropicales Desatendidas (NTDs, por sus siglas en inglés) y se enfrenta a un gran problema: la falta de un consenso general o global bien establecido para el diagnóstico y la clasificación de los niveles de gravedad en pacientes crónicos.",
        about4_3: "Estos problemas, así como los diferentes sistemas de clasificación de los que disponemos actualmente, se abordan y desarrollan con más detalle en este journal:",

        cookie_policy: "Política de Cookies",
        wip: "¡En construcción!",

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

    // Dispatch custom event for results page translation
    const languageChangeEvent = new CustomEvent('languageChanged', {
        detail: { language: lang }
    });
    document.dispatchEvent(languageChangeEvent);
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
    location.reload();
});