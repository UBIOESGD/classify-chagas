// SCRIPT FOR GENERAL FUNCTIONALITY OF THE FORM / EXTRAS

// Event listener for when the content of the page loads
document.addEventListener('DOMContentLoaded', function() {
    initTheme(); // theme management
    initFormFunctionality(); // form functionality
    translatePage(localStorage.getItem("lang") || "en"); // loads initial translation calling method from i18n.js (english by default)
});

/**
 * Main function that controls theme management by calling other small
 * functions.
 */
function initTheme() {

    const savedTheme = localStorage.getItem('theme'); // check for saved theme in localStorage
    const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;

    if (savedTheme === 'dark' || (!savedTheme && prefersDark)) { // sets initial theme based on localStorage or system preference
        setDarkMode();
    } else {
        setLightMode();
    }

    
    const themeToggleButtons = document.querySelectorAll('.theme-toggle'); // save and add event listeners for theme toggle buttons
    themeToggleButtons.forEach(button => {
        button.addEventListener('click', toggleTheme);
    });

}

// Theme toggler function
function toggleTheme() {
    if (document.documentElement.classList.contains('dark')) {
        setLightMode();
    } else {
        setDarkMode();
    }
}

// Sets all page contents into dark mode (changing tailwind classes)
function setDarkMode() {
    document.documentElement.classList.add('dark');
    localStorage.setItem('theme', 'dark'); // update localStorage
    const themeIcon = document.getElementById('theme-icon'); // updates toggle button icon for main button
    if (themeIcon) themeIcon.textContent = '🌙';
    const mobileThemeIcon = document.getElementById('mobile-theme-icon'); // updates toggle button icon for mobile button
    if (mobileThemeIcon) mobileThemeIcon.textContent = '🌙';
}

// Sets all page contents into light mode (changing tailwind classes)
function setLightMode() {
    document.documentElement.classList.remove('dark');
    localStorage.setItem('theme', 'light');
    const themeIcon = document.getElementById('theme-icon'); // updates toggle button icon for main button
    if (themeIcon) themeIcon.textContent = '☀️';
    const mobileThemeIcon = document.getElementById('mobile-theme-icon'); // updates toggle button icon for mobile button
    if (mobileThemeIcon) mobileThemeIcon.textContent = '☀️'; 
}

/**
 * Main function that controls form functionality by calling other small
 * functions.
 */
function initFormFunctionality() {
    
    const nyhaDiv = document.createElement('div'); // creates NYHA field; initially hidden
    nyhaDiv.className = 'form-container bg-white dark:bg-gray-800 p-6 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 hover:shadow-xl transition-all duration-300';
    nyhaDiv.id = 'nyhaContainer';
    nyhaDiv.style.display = 'none';
    nyhaDiv.innerHTML = `
            <label for="nyha" id="marker" class="block font-bold text-orange-600 dark:text-orange-500 text-xl pb-4 border-b-2 border-orange-200 dark:border-orange-900 mb-4" data-i18n="nyha_label">NYHA:</label>
            <select id="nyha" name="nyha" class="w-full p-3 border-2 border-orange-300 dark:border-orange-700 rounded-lg bg-gray-50 dark:bg-gray-700 dark:text-white focus:border-orange-500 focus:ring-2 focus:ring-orange-200 dark:focus:ring-orange-900 transition-all outline-none cursor-pointer">
                <option disabled selected value data-i18n="select_opt">-- select an option --</option>
                <option value="nyha1" data-i18n="nyha1">No limitation of physical activity. Ordinary physical activity does not cause undue fatigue, palpitation or shortness of breath.</option>
                <option value="nyha2" data-i18n="nyha2">Slight limitation of physical activity. Comfortable at rest. Ordinary physical activity results in fatigue, palpitation, shortness of breath or chest pain.</option>
                <option value="nyha3" data-i18n="nyha3">Marked limitation of physical activity. Comfortable at rest. Less than ordinary activity causes fatigue, palpitation, shortness of breath or chest pain.</option>
                <option value="nyha4" data-i18n="nyha4">Symptoms of heart failure at rest. Any physical activity causes further discomfort.</option>
            </select>
    `;
    
    const symptomsContainer = document.getElementById('symptoms'); // insert it just next to "symptoms" field
    if (symptomsContainer) {
        symptomsContainer.parentNode.insertBefore(nyhaDiv, symptomsContainer.nextSibling);
    }
    
    const symptomCheckboxes = document.querySelectorAll('input[name="symptoms[]"]'); // we get all symptoms checkboxes AND the deactivator one
    const noSymptomsCheckbox = document.querySelector('input[name="symptoms[]"][value="no-symptoms"]');
    
    const ecgCheckboxes = document.querySelectorAll('input[name="ecg[]"]'); // we get all ecg checkboxes AND the deactivator one
    const normalSinusCheckbox = document.querySelector('input[name="ecg[]"][value="normal"]');
    
    if (!noSymptomsCheckbox || !normalSinusCheckbox) return; // exit before next steps if the fields are not found
    
    // Handler for "No symptoms" checkbox (deactivates the rest)
    function handleNoSymptomsCheckbox() {
        const isChecked = noSymptomsCheckbox.checked;
        symptomCheckboxes.forEach(checkbox => { // if checked deactivates the rest, if not activates them back in 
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
        if (isChecked) { // ii checked, hide NYHA as well
            nyhaDiv.style.display = 'none';
        } else {
            checkIfShowNyha();
        }
    }
    
    // Handler for "Normal sinus rythm" checkbox (deactivates the rest)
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
    
    // Function that manages NYHA field visibility depending if a CHF checkbox is checked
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
    
    symptomCheckboxes.forEach(checkbox => { // aggregate event listeners to each symptom checkbox
        checkbox.addEventListener('change', function() {
            if (this === noSymptomsCheckbox) {
                handleNoSymptomsCheckbox();
            } else if (this.checked && this.value === 'chf') { // if its a CHF symptom and is checked, uncheck "No symptoms"
                noSymptomsCheckbox.checked = false;
                handleNoSymptomsCheckbox(); // reactivates other checkboxes
                checkIfShowNyha();
            } else {
                if (this.checked) { // for other symptoms
                    noSymptomsCheckbox.checked = false;
                    handleNoSymptomsCheckbox();
                }
                checkIfShowNyha();
            }
        });
    });
    
    ecgCheckboxes.forEach(checkbox => { // aggregate event listeners to each ECG checkbox
        checkbox.addEventListener('change', function() {
            if (this === normalSinusCheckbox) {
                handleNormalSinusCheckbox();
            } else if (this.checked) {
                normalSinusCheckbox.checked = false; // if other ECG field is checked, uncheck "Normal sinus rhythm"
                handleNormalSinusCheckbox();
            }
        });
    });

    // Function that checks if any of the symptoms checkboxes is checked to enable/disable send button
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
    
    
    handleNoSymptomsCheckbox(); // on init
    handleNormalSinusCheckbox();
    handleSubmitButton();
    
}