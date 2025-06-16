/**
 * This script handles the "Taking in account" box translation and interpretation in the results page.
 */

// Fields dict
const dict = {

    "no-data": {
        "en": "No data",
        "es": "Sin datos"
    },

    "symptoms": {
        "no-symptoms": {
            "en": "No symptoms",
            "es": "Sin síntomas"
        },
        "dizziness": {
            "en": "Dizziness",
            "es": "Mareo/s"
        },
        "syncope": {
            "en": "Syncope",
            "es": "Síncope"
        },
        "palpitations": {
            "en": "Palpitations",
            "es": "Palpitaciones"
        },
        "peripheral_edema": {
            "en": "Peripheral edema (CHF)",
            "es": "Edema periférico (IC)"
        },
        "wheezing": {
            "en": "Wheezing (CHF)",
            "es": "Sibilancias (IC)"
        },
        "fatigue": {
            "en": "Fatigue (CHF)",
            "es": "Fatiga (IC)"
        },
        "abdominal_distention": {
            "en": "Abdominal distention (CHF)",
            "es": "Distensión abdominal (IC)"
        },
        "weight_gain": {
            "en": "Weight gain (CHF)",
            "es": "Incremento de peso corporal (IC)"
        },
        "dyspnea": {
            "en": "Dyspnea (CHF)",
            "es": "Dísnea (IC)"
        },
        "chest_pain": {
            "en": "Chest pain",
            "es": "Dolor de pecho"
        },
        "chf": {
            "en": "Chronic Heart Failure symptoms",
            "es": "Síntomas de Insuficiencia Cardíaca crónica"
        },
        "no-chf": {
            "en": "No symptoms of Chronic Heart Failure",
            "es": "Sin síntomas de Insuficiencia Cardíaca crónica"
        }
    },

    "ecg": {
        "normal_sinus": {
            "en": "Normal sinus rhythm",
            "es": "Ritmo sinusal normal" 
        },
        "heart_rate_40": {
            "en": "Heart rate < 40 bpm",
            "es": "Frecuencia cardíaca < 40 lpm"
        },
        "sinus_node_dysfunction": {
            "en": "Sinus node dysfunction",
            "es": "Disfunción del nodo sinusal"
        },
        "atrial_fibrillation": {
            "en": "Atrial fibrillation",
            "es": "Fibrilación auricular"
        },
        "extrasystoles": {
            "en": "Polymorphic/repetitive ventricular extrasystoles",
            "es": "Extrasístoles ventriculares polimórficas/repetitivas"
        },
        "nsvt": {
            "en": "Non-sustained ventricular tachycardia (NSVT)",
            "es": "Taquicardia ventricular no sostenida (TVNS)"
        },
        "svt": {
            "en": "Sustained ventricular tachycardia (SVT)",
            "es": "Taquicardia ventricular sostenida (TVS)"
        },
        "avb_2nd": {
            "en": "Complete/2nd degree atrioventricular block (AVB)",
            "es": "Bloqueo auriculoventricular completo/de segundo grado"
        },
        "rbbb": {
            "en": "Complete right bundle branch block (RBBB)",
            "es": "Bloqueo completo de rama derecha (BCRD)"
        },
        "lbbb": {
            "en": "Left bundle branch block (LBBB)",
            "es": "Bloqueo de rama izquierda (BRI)"
        },
        "stt_changes": {
            "en": "ST-T changes",
            "es": "Cambios en el segmento ST/onda T"
        },
        "electrically_inactive_zones": {
            "en": "Electrically inactive zones",
            "es": "Zonas eléctricamente inactivas"
        },
        "sinus_bradycardia": {
            "en": "Sinus bradycardia",
            "es": "Bradicardia sinusal"
        },
        "avb_1st": {
            "en": "1st degree atrioventricular block (AVB)",
            "es": "Bloqueo auriculoventricular de primer grado"
        },
        "irbb": {
            "en": "Incomplete right bundle branch block (IRBB)",
            "es": "Bloqueo incompleto de rama derecha (BIRD)"
        },
        "lafb": {
            "en": "Upper anterior fascicular block (LAFB)",
            "es": "Bloqueo fascicular anterior izquierdo (BFAI)"
        },
        "non_stt_changes": {
            "en": "Non-specific ST-T changes",
            "es": "Cambios no específicos en el segmento ST/onda T"
        },
        "low_voltage": {
            "en": "Low voltage",
            "es": "Bajo voltaje"
        }
    },

    "xray": {
        "normal": {
            "en": "Normal",
            "es": "Normal"
        },
        "cardiomegaly": {
            "en": "Mild/Moderate Cardiomegaly",
            "es": "Cardiomegalia Leve/Moderada"
        }
    },

    "ecocardio": {
        "normal": {
            "en": "Normal",
            "es": "Normal"
        },
        "abnormal": {
            "en": "Abnormal",
            "es": "Anormal/Alterado"
        }
    },

    "mri": {
        "normal": {
            "en": "Normal",
            "es": "Normal"
        },
        "myocardial_fibrosis": {
            "en": "Myocardial fibrosis",
            "es": "Fibrosis miocárdica"
        }
    }
};

/**
 * Translates the result data fields based on the current language
 * @param {string} lang - Language code ('en' or 'es')
 */
function translateResultsData(lang) {
    // Get all result spans
    const resultSpans = document.querySelectorAll('[data-result]');
    
    resultSpans.forEach(span => {
        const resultType = span.getAttribute('data-result');
        
        if (resultType === 'no-data') {
            span.textContent = dict["no-data"][lang];
        } else if (resultType === 'symptoms') {
            translateSymptoms(span, lang);
        } else if (resultType === 'ecg') {
            translateEcg(span, lang);
        } else if (resultType === 'xray') {
            translateSingleField(span, lang, 'xray');
        } else if (resultType === 'ecocardio') {
            translateSingleField(span, lang, 'ecocardio');
        } else if (resultType === 'mri') {
            translateSingleField(span, lang, 'mri');
        }
    });
}

/**
 * Translates symptoms with CHF priority logic
 * @param {HTMLElement} span - The span element containing symptoms
 * @param {string} lang - Language code
 */
function translateSymptoms(span, lang) {
    const symptomsText = span.textContent.trim();
    
    if (symptomsText === 'No data' || symptomsText === 'Sin datos') {
        span.textContent = dict["no-data"][lang];
        return;
    }
    
    const symptoms = symptomsText.split(', ').map(s => s.trim());
    
    // Check if CHF symptoms are present (priority logic)
    const chfSymptoms = ['peripheral_edema', 'wheezing', 'fatigue', 'abdominal_distention', 'weight_gain', 'dyspnea'];
    const hasChfSymptom = symptoms.some(symptom => chfSymptoms.includes(symptom));
    
    if (hasChfSymptom && symptoms.includes('no-chf')) {
        // Remove no-chf if CHF symptoms are present
        const filteredSymptoms = symptoms.filter(s => s !== 'no-chf');
        translateSymptomsList(span, filteredSymptoms, lang);
    } else if (symptoms.includes('chf')) {
        // If 'chf' is present, show only CHF symptoms message
        span.textContent = dict.symptoms.chf[lang];
    } else if (symptoms.includes('no-chf')) {
        // If only 'no-chf' is present
        span.textContent = dict.symptoms["no-chf"][lang];
    } else {
        // Translate individual symptoms
        translateSymptomsList(span, symptoms, lang);
    }
}

/**
 * Translates a list of individual symptoms
 * @param {HTMLElement} span - The span element
 * @param {Array} symptoms - Array of symptom keys
 * @param {string} lang - Language code
 */
function translateSymptomsList(span, symptoms, lang) {
    const translatedSymptoms = symptoms.map(symptom => {
        return dict.symptoms[symptom] ? dict.symptoms[symptom][lang] : symptom;
    });
    span.textContent = translatedSymptoms.join(', ');
}

/**
 * Translates ECG findings
 * @param {HTMLElement} span - The span element containing ECG data
 * @param {string} lang - Language code
 */
function translateEcg(span, lang) {
    const ecgText = span.textContent.trim();
    
    if (ecgText === 'No data' || ecgText === 'Sin datos') {
        span.textContent = dict["no-data"][lang];
        return;
    }
    
    const ecgFindings = ecgText.split(', ').map(s => s.trim());
    const translatedFindings = ecgFindings.map(finding => {
        return dict.ecg[finding] ? dict.ecg[finding][lang] : finding;
    });
    
    span.textContent = translatedFindings.join(', ');
}

/**
 * Translates single field values (xray, ecocardio, mri)
 * @param {HTMLElement} span - The span element
 * @param {string} lang - Language code
 * @param {string} fieldType - Type of field (xray, ecocardio, mri)
 */
function translateSingleField(span, lang, fieldType) {
    const fieldText = span.textContent.trim();
    
    if (fieldText === 'No data' || fieldText === 'Sin datos') {
        span.textContent = dict["no-data"][lang];
        return;
    }
    
    if (dict[fieldType][fieldText]) {
        span.textContent = dict[fieldType][fieldText][lang];
    }
}

/**
 * Syncs with the main translation system
 */
function syncWithMainTranslation() {
    const lang = localStorage.getItem("lang") || "en";
    translateResultsData(lang);
}

// Event listener for when the page loads
document.addEventListener("DOMContentLoaded", () => {
    syncWithMainTranslation();
});

// Listen for language changes from the main translation system
document.addEventListener("languageChanged", (event) => {
    translateResultsData(event.detail.language);
});

// Also listen for storage changes in case language is changed in another tab
window.addEventListener('storage', (event) => {
    if (event.key === 'lang') {
        translateResultsData(event.newValue || 'en');
    }
});

// Observe changes in language selectors to trigger translation
const observer = new MutationObserver(() => {
    syncWithMainTranslation();
});

// Start observing when selectors are available
document.addEventListener("DOMContentLoaded", () => {
    const languageSelector = document.getElementById("language-selector");
    const mobileLanguageSelector = document.getElementById("mobile-language-selector");
    
    if (languageSelector) {
        languageSelector.addEventListener('change', () => {
            setTimeout(syncWithMainTranslation, 100); // Small delay to ensure localStorage is updated
        });
    }
    
    if (mobileLanguageSelector) {
        mobileLanguageSelector.addEventListener('change', () => {
            setTimeout(syncWithMainTranslation, 100);
        });
    }
});