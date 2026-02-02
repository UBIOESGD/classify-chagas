/**
 * This script contains the handling of necessary functionality and extras of the page, such as
 * the dark mode, dynamic fields, some elements of the translation and validation of the form.
 */

// Main event listener
document.addEventListener('DOMContentLoaded', function() {
    initTheme();
    initFormFunctionality();
    initPopupBanner();
    const lang = localStorage.getItem("lang") || "en";
    translatePage(lang);
    updateLogos(lang);
});

/**
 * Function that inits the saved theme in localStorage.
 */
function initTheme() {

    const savedTheme = localStorage.getItem('theme');
    const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;

    if (savedTheme === 'dark' || (!savedTheme && prefersDark)) {
        setDarkMode();
    } else {
        setLightMode();
    }

    
    const themeToggleButtons = document.querySelectorAll('.theme-toggle');
    themeToggleButtons.forEach(button => {
        button.addEventListener('click', toggleTheme);
    });

}

/**
 * Function that handles the toggle between dark/light themes.
 */
function toggleTheme() {
    if (document.documentElement.classList.contains('dark')) {
        setLightMode();
    } else {
        setDarkMode();
    }
    updateLogos(localStorage.getItem("lang") || "en");
}

/**
 * Function that handles the setting of dark mode when clicked.
 */
function setDarkMode() {
    document.documentElement.classList.add('dark');
    localStorage.setItem('theme', 'dark');
    const themeIcon = document.getElementById('theme-icon');
    if (themeIcon) themeIcon.textContent = '🌙';
    const mobileThemeIcon = document.getElementById('mobile-theme-icon');
    if (mobileThemeIcon) mobileThemeIcon.textContent = '🌙';
}

/**
 * Function that handles the setting of light mode when clicked.
 */
function setLightMode() {
    document.documentElement.classList.remove('dark');
    localStorage.setItem('theme', 'light');
    const themeIcon = document.getElementById('theme-icon');
    if (themeIcon) themeIcon.textContent = '☀️';
    const mobileThemeIcon = document.getElementById('mobile-theme-icon');
    if (mobileThemeIcon) mobileThemeIcon.textContent = '☀️'; 
}

/**
 * Function that handles the update of the ISGlobal logos when toggled the
 * change of theme.
 */
function updateLogos(lang) {
    const isDark = document.documentElement.classList.contains('dark');
    const logoFile = isDark ? 'full-dark.png' : 'full-light.png';
    const logoPath = `public/brand-logos/${lang}/${logoFile}`;
    
    const logos = document.querySelectorAll('.logo');
    logos.forEach(logo => {
        logo.src = logoPath;
    });
}

/**
 * Function that handles the init of different functionalities of 
 * the form, such as the NYHA field container, and such.
 * Inside contains different functions that all lead to micro-management tools
 * of these main functionalities handled by the tool.
 */
function initFormFunctionality() {
    
    const nyhaDiv = document.createElement('div');
    nyhaDiv.className = 'form-container bg-white dark:bg-gray-800 p-6 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 hover:shadow-xl transition-all duration-300';
    nyhaDiv.id = 'nyhaContainer';
    nyhaDiv.style.display = 'none';
    nyhaDiv.innerHTML = `
            <label for="nyha" id="marker" class="block font-medium text-orange-600 dark:text-orange-500 text-xl pb-4 border-b-2 border-orange-200 dark:border-orange-900 mb-4" data-i18n="nyha_label">NYHA:</label>
            <select id="nyha" name="nyha" class="w-full p-3 border-2 border-orange-300 dark:border-orange-700 rounded-lg bg-gray-50 dark:bg-gray-700 dark:text-white focus:border-orange-500 focus:ring-2 focus:ring-orange-200 dark:focus:ring-orange-900 transition-all outline-none cursor-pointer">
                <option disabled selected value data-i18n="select_opt">-- select an option --</option>
                <option value="nyha1" data-i18n="nyha1">No limitation of physical activity. Ordinary physical activity does not cause undue fatigue, palpitation or shortness of breath.</option>
                <option value="nyha2" data-i18n="nyha2">Slight limitation of physical activity. Comfortable at rest. Ordinary physical activity results in fatigue, palpitation, shortness of breath or chest pain.</option>
                <option value="nyha3" data-i18n="nyha3">Marked limitation of physical activity. Comfortable at rest. Less than ordinary activity causes fatigue, palpitation, shortness of breath or chest pain.</option>
                <option value="nyha4" data-i18n="nyha4">Symptoms of heart failure at rest. Any physical activity causes further discomfort.</option>
            </select>
    `;
    
    const symptomsContainer = document.getElementById('symptoms');
    if (symptomsContainer) {
        symptomsContainer.parentNode.insertBefore(nyhaDiv, symptomsContainer.nextSibling);
    }
    
    const symptomCheckboxes = document.querySelectorAll('input[name="symptoms[]"]');
    const noSymptomsCheckbox = document.querySelector('input[name="symptoms[]"][value="no-symptoms"]');
    
    const ecgCheckboxes = document.querySelectorAll('input[name="ecg[]"]');
    const normalSinusCheckbox = document.querySelector('input[name="ecg[]"][value="normal"]');
    
    if (!noSymptomsCheckbox || !normalSinusCheckbox) return;
    
    function handleNoSymptomsCheckbox() {
        const isChecked = noSymptomsCheckbox.checked;
        symptomCheckboxes.forEach(checkbox => {
            if (checkbox !== noSymptomsCheckbox) {
                if (isChecked) {
                    checkbox.checked = false;
                    checkbox.parentElement.classList.add('opacity-50');
                    checkbox.disabled = true;
                } else {
                    checkbox.disabled = false;
                    checkbox.parentElement.classList.remove('opacity-50');
                }
            }
        });
        if (isChecked) {
            nyhaDiv.style.display = 'none';
        } else {
            checkIfShowNyha();
        }
    }
    
    function handleNormalSinusCheckbox() {
        const isChecked = normalSinusCheckbox.checked;
        ecgCheckboxes.forEach(checkbox => {
            if (checkbox !== normalSinusCheckbox) {
                if (isChecked) {
                    checkbox.checked = false;
                    checkbox.parentElement.classList.add('opacity-50');
                    checkbox.disabled = true;
                } else {
                    checkbox.disabled = false;
                    checkbox.parentElement.classList.remove('opacity-50');
                }
            }
        });
    }
    
    function checkIfShowNyha() {
        if (noSymptomsCheckbox.checked) {
            nyhaDiv.style.display = 'none';
            return;
        }
        const hasChfSymptom = Array.from(symptomCheckboxes).some(checkbox => 
            checkbox.value === 'chf' && checkbox.checked
        );
        nyhaDiv.style.display = hasChfSymptom ? 'block' : 'none';
    }
    
    symptomCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            if (this === noSymptomsCheckbox) {
                handleNoSymptomsCheckbox();
            } else if (this.checked && this.value === 'chf') {
                noSymptomsCheckbox.checked = false;
                handleNoSymptomsCheckbox();
                checkIfShowNyha();
            } else {
                if (this.checked) {
                    noSymptomsCheckbox.checked = false;
                    handleNoSymptomsCheckbox();
                }
                checkIfShowNyha();
            }
        });
    });
    
    ecgCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            if (this === normalSinusCheckbox) {
                handleNormalSinusCheckbox();
            } else if (this.checked) {
                normalSinusCheckbox.checked = false;
                handleNormalSinusCheckbox();
            }
        });
    });

    function handleSubmitButton() {
        const symptomCheckboxes = document.querySelectorAll("input[name='symptoms[]']");
        const submitButton = document.querySelector("#submit");
        const requiredText = document.querySelector("#required_text");
        const anyChecked = Array.from(symptomCheckboxes).some(checkbox => checkbox.checked);
        
        submitButton.disabled = !anyChecked;
        
        if (anyChecked) {
            requiredText.classList.add("hidden");
            submitButton.classList.remove("hover:cursor-not-allowed");
        } else {
            requiredText.classList.remove("hidden");
            submitButton.classList.add("hover:cursor-not-allowed");
        }
    }
    
    symptomCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', handleSubmitButton);
    });
    
    
    handleNoSymptomsCheckbox();
    handleNormalSinusCheckbox();
    handleSubmitButton();
    
}

/**
 * Function that handles the cookie popup banner when opened
 * the page for the first time.
 */
function initPopupBanner() {
    
    const hasAccepted = localStorage.getItem('popupAccepted');
    
    if (hasAccepted === 'true') {
        return; 
    }
    
    // HTML popup
    const bannerHTML = `
        <div id="popupBanner" class="fixed bottom-0 left-0 right-0 bg-white/90 dark:bg-gray-800/90 backdrop-blur-sm border-t-2 border-blue-500 shadow-2xl z-50 transform translate-y-full transition-all duration-500 ease-out">
            <div class="container mx-auto px-4 py-4 sm:px-6 lg:px-8">
                <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                    <div class="flex-1 text-center sm:text-left">
                        <p class="text-gray-700 dark:text-gray-200 text-sm sm:text-base" data-i18n="popup_message">
                            This site only uses cookies that are necessary to its correct functionality. Learn more by clicking 'Cookie Policy'.
                        </p>
                    </div>
                    <button id="acceptPopup" class="px-6 py-2 bg-blue-500 hover:bg-blue-600 text-white font-semibold rounded-lg shadow-md hover:shadow-lg transition-all duration-400 whitespace-nowrap">
                        <span data-i18n="popup_button">Understood!</span>
                    </button>
                    <a 
                        href="index.php?action=cookie-policy" 
                        class="text-gray-800 font-light hover:text-blue-500 dark:text-gray-400 dark:hover:text-blue-500 transition-colors">
                        <span data-i18n="cookies_popup">Cookie Policy</span>
                    </a>
                </div>
            </div>
        </div>
    `;
    
    document.body.insertAdjacentHTML('beforeend', bannerHTML);
    
    const banner = document.getElementById('popupBanner');
    const acceptButton = document.getElementById('acceptPopup');
    
    setTimeout(() => {
        banner.style.transform = 'translateY(0)';
    }, 500);
    
    acceptButton.addEventListener('click', function() {
        
        localStorage.setItem('popupAccepted', 'true');
        
        banner.style.transform = 'translateY(100%)';
        
        setTimeout(() => {
            banner.remove();
        }, 300);
    });
}