/**
 * This script contains the handling of necessary functionality and extras of the page, such as
 * the dark mode, dynamic fields, some elements of the translation and validation of the form.
 */

// Main event listener that activates when the content loads. Calls main handlers
document.addEventListener('DOMContentLoaded', function() {
    initTheme();
    initFormFunctionality();
    initPopupBanner();
    initManageCookiesButton();
    const lang = localStorage.getItem("lang") || "en";
    translatePage(lang);
    updateLogos(lang);
});

/**
 * Function that inits the saved theme in localStorage.
 */
function initTheme() {
    const savedTheme = localStorage.getItem('theme');
    const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches; // css media feature that detects if the user prefers dark mode colors
    if (savedTheme === 'dark' || (!savedTheme && prefersDark)) {
        setDarkMode();
    } else {
        setLightMode();
    }
    const themeToggleButtons = document.querySelectorAll('.theme-toggle'); // for each button with the tag 'theme-toggle', adds an event listener that calls the theme toggle function 
    themeToggleButtons.forEach(button => {
        button.addEventListener('click', toggleTheme);
    });
}

/**
 * Function that handles the toggle between dark/light themes.
 */
function toggleTheme() {
    if (document.documentElement.classList.contains('dark')) { // conditional to see if the html elements contain the 'dark' class, and if so, sets the contrary theme (because we are toggling the theme!!)
        setLightMode();
    } else { 
        setDarkMode();
    }
    updateLogos(localStorage.getItem("lang") || "en"); // when the theme is toggled, the logos are updated using their current language. if not present, uses english as a default
}

/**
 * Function that handles the setting of dark mode when clicked.
 */
function setDarkMode() {
    document.documentElement.classList.add('dark'); // adds the 'dark' class in cascade to all html elems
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
    document.documentElement.classList.remove('dark'); // removes the 'dark' class in cascade to all html elems
    localStorage.setItem('theme', 'light');
    const themeIcon = document.getElementById('theme-icon');
    if (themeIcon) themeIcon.textContent = '☀️';
    const mobileThemeIcon = document.getElementById('mobile-theme-icon');
    if (mobileThemeIcon) mobileThemeIcon.textContent = '☀️'; 
}

/**
 * Function that handles the update of the ISGlobal logos when toggled the
 * change of theme. NOTE: For its proper and intended use, the files have to remain
 * named with the same format within the same path.
 */
function updateLogos(lang) {
    const isDark = document.documentElement.classList.contains('dark'); 
    const logoFile = isDark ? 'full-dark.png' : 'full-light.png'; // composed conditional that selects files according to the specific 'full-xxxx' format
    const logoPath = `public/brand-logos/${lang}/${logoFile}`; // building of the specific logo path based on the previous format and language
    const logos = document.querySelectorAll('.logo'); // updates the 'src' tag on all logo classes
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
    nyhaDiv.style.display = 'none'; // we initialy set displayNone to make it not visible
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
        symptomsContainer.parentNode.insertBefore(nyhaDiv, symptomsContainer.nextSibling); // inserts the nyha div after the symptoms container
    }
    
    const symptomCheckboxes = document.querySelectorAll('input[name="symptoms[]"]');
    const noSymptomsCheckbox = document.querySelector('input[name="symptoms[]"][value="no-symptoms"]');
    
    const ecgCheckboxes = document.querySelectorAll('input[name="ecg[]"]');
    const normalSinusCheckbox = document.querySelector('input[name="ecg[]"][value="normal"]');
    
    if (!noSymptomsCheckbox || !normalSinusCheckbox) return;
    
    /**
     * Function that handles the behaviour of the elements when clicking
     * 'No Symptoms'.
     */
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
            nyhaDiv.style.display = 'none'; // ensures that if 'no symptoms' is checked, nyha can not be displayed
        } else {
            checkIfShowNyha();
        }
    }
    
    /**
     * Function that handles the elements behaviour when clicking
     * 'Normal Sinus Rythm' checkbox.
     */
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
    
    /**
     * Function that checks if the nyha field should be displayed.
     */
    function checkIfShowNyha() {

        if (noSymptomsCheckbox.checked) { // if no symptoms checkbox is checked do not display nyha div
            nyhaDiv.style.display = 'none';
            return;
        }

        const hasChfSymptom = Array.from(symptomCheckboxes).some(checkbox =>
            checkbox.value === 'chf' && checkbox.checked 
        );

        nyhaDiv.style.display = hasChfSymptom ? 'block' : 'none'; // composed conditional: if any chf is checked, display nyha div
    }
    
    symptomCheckboxes.forEach(checkbox => { // for each checkbox, we add an event listener to handle each selection change in symptoms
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
    
    ecgCheckboxes.forEach(checkbox => { // for each checkbox, we add an event listener to handle each selection change in ecg
        checkbox.addEventListener('change', function() {
            if (this === normalSinusCheckbox) {
                handleNormalSinusCheckbox();
            } else if (this.checked) {
                normalSinusCheckbox.checked = false;
                handleNormalSinusCheckbox();
            }
        });
    });

    /**
     * Function that handles the behaviour of the submit button depending on the conditions of
     * the rest of the questionnaire.
     */
    function handleSubmitButton() {
        const symptomCheckboxes = document.querySelectorAll("input[name='symptoms[]']");
        const submitButton = document.querySelector("#submit");
        const requiredText = document.querySelector("#required_text");
        const anyChecked = Array.from(symptomCheckboxes).some(checkbox => checkbox.checked); 
        
        submitButton.disabled = !anyChecked;
        
        if (anyChecked) { // if theres anything checked, required text disappears and we let the user hover
            requiredText.classList.add("hidden");
            submitButton.classList.remove("hover:cursor-not-allowed");
        } else { // if not, we make required text appear again and we disable hover with cursor
            requiredText.classList.remove("hidden");
            submitButton.classList.add("hover:cursor-not-allowed");
        }
    }
    
    symptomCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', handleSubmitButton);
    });
    
    // handlers
    handleNoSymptomsCheckbox();
    handleNormalSinusCheckbox();
    handleSubmitButton();
    
}

/**
 * Function that handles the cookie popup banner when opened
 * the page for the first time.
 */
function getCookie(name) {
    const value = `; ${document.cookie}`;
    const parts = value.split(`; ${name}=`);
    if (parts.length === 2) return parts.pop().split(';').shift();
    return null;
}

function setCookie(name, value, days) {
    const date = new Date();
    date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
    const expires = `expires=${date.toUTCString()}`;
    document.cookie = `${name}=${value};${expires};path=/;SameSite=Lax`;
}

function showPopupBanner() {
    if (document.getElementById('popupBanner')) {
        return; // if banner already active we end the function
    }
    const bannerHTML = `
        <div id="popupBanner" class="fixed bottom-0 left-0 right-0 bg-white/90 dark:bg-gray-800/90 backdrop-blur-sm border-t-2 border-blue-500 shadow-2xl z-50 transform translate-y-full transition-all duration-500 ease-out">
            <div class="container mx-auto px-4 py-4 sm:px-6 lg:px-8">
                <div class="flex flex-col gap-4">
                    <div class="flex-1 text-center sm:text-left">
                        <p class="text-gray-700 dark:text-gray-200 text-sm font-semibold sm:text-base" data-i18n="popup_message">
                            -
                        </p>
                    </div>
                    
                    <div class="flex items-center justify-between p-3 bg-gray-100 dark:bg-gray-700 rounded-lg opacity-75">
                        <div class="flex-1">
                            <p class="font-semibold text-gray-800 dark:text-gray-200" data-i18n="popup_functional">-</p>
                            <p class="text-sm text-gray-600 dark:text-gray-400" data-i18n="popup_purpose_mandatory">-</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-not-allowed">
                            <input type="checkbox" class="sr-only peer" checked disabled>
                            <div class="w-11 h-6 bg-gray-400 rounded-full peer dark:bg-gray-500 peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 peer-checked:bg-blue-400 dark:peer-checked:bg-blue-500"></div>
                        </label>
                    </div>

                    <div class="flex items-center justify-between p-3 bg-gray-100 dark:bg-gray-700 rounded-lg">
                        <div class="flex-1">
                            <p class="font-semibold text-gray-800 dark:text-gray-200" data-i18n="popup_analytics">-</p>
                            <p class="text-sm text-gray-600 dark:text-gray-400" data-i18n="popup_purpose_optional">-</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" id="analyticsToggle" class="sr-only peer" checked>
                            <div class="w-11 h-6 bg-gray-300 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-600 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-500"></div>
                        </label>
                    </div>
                    
                    <div class="flex flex-col sm:flex-row items-center justify-between gap-3">
                        <button id="acceptPopup" class="w-full sm:w-auto px-6 py-2 bg-blue-500 hover:bg-blue-600 text-white font-semibold rounded-lg shadow-md hover:shadow-lg transition-all duration-400">
                            <span data-i18n="popup_button">-</span>
                        </button>
                        <a 
                            href="index.php?action=cookie-policy" 
                            class="text-gray-800 font-light hover:text-blue-500 dark:text-gray-400 dark:hover:text-blue-500 transition-colors">
                            <span data-i18n="cookies_popup">Cookie Policy</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    `;
    document.body.insertAdjacentHTML('beforeend', bannerHTML);
    const banner = document.getElementById('popupBanner');
    const acceptButton = document.getElementById('acceptPopup');
    const analyticsToggle = document.getElementById('analyticsToggle');
    setTimeout(() => {
        banner.style.transform = 'translateY(0)';
    }, 100);
    acceptButton.addEventListener('click', function() {
        const analyticsAccepted = analyticsToggle.checked;
        setCookie('analyticsAccepted', analyticsAccepted ? 'true' : 'false', 365); // if they accept we define the cookie with 1 year
        banner.style.transform = 'translateY(100%)';
        setTimeout(() => {
            banner.remove();
            location.reload();
        }, 300);
    });

}

/**
 * Function that detects if the analyticsAccepted cookie is not
 * set and displays the popup to either accept or decline it.
 */
function initPopupBanner() {
    const analyticsCookie = getCookie('analyticsAccepted');
    if (!analyticsCookie) {
        showPopupBanner();
    }
}

/**
 * Function that inits the functionalities of
 * the manage cookies button in Cookie Policy page.
 */
function initManageCookiesButton() {
    const manageCookiesBtn = document.getElementById('manageCookiesBtn');
    if (manageCookiesBtn) {
        manageCookiesBtn.addEventListener('click', function() {
            setCookie('analyticsAccepted', 'false', 0); // we set instant expiration for the analytics Cookie
            location.reload();
        });
    }
}