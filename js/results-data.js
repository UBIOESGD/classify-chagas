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
        "normal": {
            "en": "Normal sinus rhythm",
            "es": "Ritmo sinusal normal" 
        },
        "sinus-brady": {
            "en": "Heart rate < 40 bpm",
            "es": "Frecuencia cardíaca < 40 lpm"
        },
        "sinus-node": {
            "en": "Sinus node dysfunction",
            "es": "Disfunción del nodo sinusal"
        },
        "af": {
            "en": "Atrial fibrillation",
            "es": "Fibrilación auricular"
        },
        "ves": {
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
        "avb": {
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
        "t-changes": {
            "en": "ST-T changes",
            "es": "Cambios en el segmento ST/onda T"
        },
        "inactive-zones": {
            "en": "Electrically inactive zones",
            "es": "Zonas eléctricamente inactivas"
        },
        "sinus-brad": {
            "en": "Sinus bradycardia",
            "es": "Bradicardia sinusal"
        },
        "irbb": {
            "en": "Incomplete right bundle branch block (IRBB)",
            "es": "Bloqueo incompleto de rama derecha (BIRD)"
        },
        "lafb": {
            "en": "Upper anterior fascicular block (LAFB)",
            "es": "Bloqueo fascicular anterior izquierdo (BFAI)"
        },
        "no-t-changes": {
            "en": "Non-specific ST-T changes",
            "es": "Cambios no específicos en el segmento ST/onda T"
        },
        "low-voltage": {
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
        "myocardial-f": {
            "en": "Myocardial fibrosis",
            "es": "Fibrosis miocárdica"
        }
    }
};

/**
 * Stores original values in data attributes for bidirectional translation.
 */
function storeOriginalValues() {
    const resultSpans = document.querySelectorAll('[data-result]');
    resultSpans.forEach(span => {
        if (!span.hasAttribute('data-original-value')) { // only stores data if not already stored
            const originalText = span.textContent.trim();
            span.setAttribute('data-original-value', originalText);
        }
    });
}

/**
 * Translates the result data fields based on the current language
 * @param {string} lang - Language code ('en' or 'es')
 */
function translateResultsData(lang) {
    const resultSpans = document.querySelectorAll('[data-result]'); // get all result spans
    resultSpans.forEach(span => {  // for each span attribute translates accordingly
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
 * Translates symptoms with CHF priority logic using original values
 * @param {HTMLElement} span - The span element containing symptoms
 * @param {string} lang - Language code
 */
function translateSymptoms(span, lang) {
    // Use original value if available, otherwise current text
    const originalText = span.getAttribute('data-original-value') || span.textContent.trim();
    
    // Check if it's "No data" in any language
    if (originalText === 'No data' || originalText === 'Sin datos') {
        span.textContent = dict["no-data"][lang];
        return;
    }
    
    const symptoms = originalText.split(', ').map(s => s.trim());
    
    // Priority logic: CHF symptoms take precedence
    if (symptoms.includes('chf')) {
        span.textContent = dict.symptoms.chf[lang];
    } else if (symptoms.includes('no-chf')) {
        span.textContent = dict.symptoms["no-chf"][lang];
    } else if (symptoms.includes('no-symptoms')) {
        span.textContent = dict.symptoms["no-symptoms"][lang];
    } else {
        // If none of the main categories, translate individual symptoms
        const translatedSymptoms = symptoms.map(symptom => {
            return dict.symptoms[symptom] ? dict.symptoms[symptom][lang] : symptom;
        }).filter(s => s); // Remove empty translations
        
        span.textContent = translatedSymptoms.length > 0 ? translatedSymptoms.join(', ') : dict["no-data"][lang];
    }
}

/**
 * Translates ECG findings (array of findings) using original values
 * @param {HTMLElement} span - The span element containing ECG data
 * @param {string} lang - Language code
 */
function translateEcg(span, lang) {
    // Use original value if available, otherwise current text
    const originalText = span.getAttribute('data-original-value') || span.textContent.trim();
    
    // Check if it's "No data" in any language
    if (originalText === 'No data' || originalText === 'Sin datos') {
        span.textContent = dict["no-data"][lang];
        return;
    }
    
    const ecgFindings = originalText.split(', ').map(s => s.trim());
    const translatedFindings = [];
    
    ecgFindings.forEach(finding => {
        if (dict.ecg[finding]) {
            translatedFindings.push(dict.ecg[finding][lang]);
        } else {
            // Keep original if no translation found
            translatedFindings.push(finding);
        }
    });
    
    span.textContent = translatedFindings.length > 0 ? translatedFindings.join(', ') : dict["no-data"][lang];
}

/**
 * Translates single field values (xray, ecocardio, mri) using original values
 * @param {HTMLElement} span - The span element
 * @param {string} lang - Language code
 * @param {string} fieldType - Type of field (xray, ecocardio, mri)
 */
function translateSingleField(span, lang, fieldType) {
    // Use original value if available, otherwise current text
    const originalText = span.getAttribute('data-original-value') || span.textContent.trim();
    
    // Check if it's "No data" in any language
    if (originalText === 'No data' || originalText === 'Sin datos') {
        span.textContent = dict["no-data"][lang];
        return;
    }
    
    if (dict[fieldType] && dict[fieldType][originalText]) {
        span.textContent = dict[fieldType][originalText][lang];
    }
    // If no translation found, keep original text (for LVEF numbers, etc.)
}

/**
 * Gets current language from localStorage or defaults to English
 * @returns {string} Language code
 */
function getCurrentLanguage() {
    return localStorage.getItem("lang") || "en";
}

/**
 * Initial translation on page load
 */
function initializeTranslation() {
    // First store original values, then translate
    storeOriginalValues();
    const lang = getCurrentLanguage();
    translateResultsData(lang);
}

// Event listener for when the page loads
document.addEventListener("DOMContentLoaded", () => {
    initializeTranslation();
});

// Listen for language changes from the main translation system
document.addEventListener("languageChanged", (event) => {
    translateResultsData(event.detail.language);
});

// Listen for storage changes in case language is changed in another tab
window.addEventListener('storage', (event) => {
    if (event.key === 'lang') {
        translateResultsData(event.newValue || 'en');
    }
});

// Additional fallback: Check for language changes periodically
let lastLanguage = getCurrentLanguage();
setInterval(() => {
    const currentLanguage = getCurrentLanguage();
    if (currentLanguage !== lastLanguage) {
        translateResultsData(currentLanguage);
        lastLanguage = currentLanguage;
    }
}, 500); // Check every 500ms

// Observer to detect when language selector changes
const observeLanguageSelectors = () => {
    const languageSelector = document.getElementById("language-selector");
    const mobileLanguageSelector = document.getElementById("mobile-language-selector");
    
    if (languageSelector) {
        languageSelector.addEventListener('change', () => {
            // Small delay to ensure localStorage is updated by main i18n script
            setTimeout(() => {
                translateResultsData(languageSelector.value);
            }, 100);
        });
    }
    
    if (mobileLanguageSelector) {
        mobileLanguageSelector.addEventListener('change', () => {
            setTimeout(() => {
                translateResultsData(mobileLanguageSelector.value);
            }, 100);
        });
    }
};

// Initialize language selector observers when DOM is ready
document.addEventListener("DOMContentLoaded", observeLanguageSelectors);

// Also observe when selectors are dynamically added
const observer = new MutationObserver(() => {
    observeLanguageSelectors();
});

// Start observing the document for changes
observer.observe(document.body, {
    childList: true,
    subtree: true
});