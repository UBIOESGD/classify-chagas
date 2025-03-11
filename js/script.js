document.addEventListener('DOMContentLoaded', function() {
    // Theme management
    initTheme();
    
    // Form functionality
    initFormFunctionality();
});

function initTheme() {
    // Check for saved theme in localStorage
    const savedTheme = localStorage.getItem('theme');
    const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
    
    // Set initial theme based on localStorage or system preference
    if (savedTheme === 'dark' || (!savedTheme && prefersDark)) {
        setDarkMode();
    } else {
        setLightMode();
    }
    
    // Add event listeners for theme toggle buttons
    const themeToggleButtons = document.querySelectorAll('.theme-toggle');
    themeToggleButtons.forEach(button => {
        button.addEventListener('click', toggleTheme);
    });
}

function toggleTheme() {
    if (document.documentElement.classList.contains('dark')) {
        setLightMode();
    } else {
        setDarkMode();
    }
}

function setDarkMode() {
    document.documentElement.classList.add('dark');
    localStorage.setItem('theme', 'dark');
    
    // Update toggle button appearance for main button
    const themeIcon = document.getElementById('theme-icon');
    const themeText = document.getElementById('theme-text');
    if (themeIcon) themeIcon.textContent = '🌙';
    if (themeText) themeText.textContent = 'Dark Mode';
    
    // Update toggle button appearance for mobile button
    const mobileThemeIcon = document.getElementById('mobile-theme-icon');
    const mobileThemeText = document.getElementById('mobile-theme-text');
    if (mobileThemeIcon) mobileThemeIcon.textContent = '🌙';
    if (mobileThemeText) mobileThemeText.textContent = 'Dark Mode';
}

function setLightMode() {
    document.documentElement.classList.remove('dark');
    localStorage.setItem('theme', 'light');
    
    // Update toggle button appearance for main button
    const themeIcon = document.getElementById('theme-icon');
    const themeText = document.getElementById('theme-text');
    if (themeIcon) themeIcon.textContent = '☀️';
    if (themeText) themeText.textContent = 'Light Mode';
    
    // Update toggle button appearance for mobile button
    const mobileThemeIcon = document.getElementById('mobile-theme-icon');
    const mobileThemeText = document.getElementById('mobile-theme-text');
    if (mobileThemeIcon) mobileThemeIcon.textContent = '☀️';
    if (mobileThemeText) mobileThemeText.textContent = 'Light Mode';
}

function initFormFunctionality() {
    // Crear el elemento NYHA oculto inicialmente
    const nyhaDiv = document.createElement('div');
    nyhaDiv.className = 'form-container bg-white dark:bg-gray-700 p-4 rounded-md shadow mt-6';
    nyhaDiv.id = 'nyhaContainer';
    nyhaDiv.style.display = 'none';
    nyhaDiv.innerHTML = `
        <label for="nyha" id="marker" class="block font-semibold text-orange-600 underline text-lg pb-2">NYHA:</label>
        <select id="nyha" name="nyha" class="w-full p-2 border border-orange-600 rounded bg-gray-50 dark:bg-gray-600 dark:text-white">
            <option disabled selected value>-- select an option --</option>
            <option value="nyha1">Without any restrictions for physical activity.</option>
            <option value="nyha2">Light restriction/s for physical activity.</option>
            <option value="nyha3">Heavy restriction/s for physical activity.</option>
            <option value="nyha4">Total inability to maintain physical activity of any kind.</option>
        </select>
    `;
    
    // Insertar después del contenedor de síntomas
    const symptomsContainer = document.getElementById('symptoms');
    if (symptomsContainer) {
        symptomsContainer.parentNode.insertBefore(nyhaDiv, symptomsContainer.nextSibling);
    }
    
    // Obtener todos los checkboxes de síntomas
    const symptomCheckboxes = document.querySelectorAll('input[name="symptoms[]"]');
    const noSymptomsCheckbox = document.querySelector('input[name="symptoms[]"][value="no-symptoms"]');
    
    // Obtener todos los checkboxes de ECG
    const ecgCheckboxes = document.querySelectorAll('input[name="ecg[]"]');
    const normalSinusCheckbox = document.querySelector('input[name="ecg[]"][value="normal"]');
    
    if (!noSymptomsCheckbox || !normalSinusCheckbox) return; // Exit if elements not found
    
    // Función para manejar checkbox "No symptoms"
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
        
        // Si "No symptoms" está marcado, escondemos NYHA
        if (isChecked) {
            nyhaDiv.style.display = 'none';
        } else {
            checkIfShowNyha();
        }
    }
    
    // Función para manejar checkbox "Normal sinus rhythm"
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
    
    // Función para revisar si algún síntoma CHF está marcado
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
    
    // Agregar event listeners a cada checkbox de síntomas
    symptomCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            if (this === noSymptomsCheckbox) {
                handleNoSymptomsCheckbox();
            } else if (this.checked && this.value === 'chf') {
                // Si es un síntoma CHF y está marcado, desmarcamos "No symptoms"
                noSymptomsCheckbox.checked = false;
                handleNoSymptomsCheckbox(); // Para rehabilitar los otros checkboxes
                checkIfShowNyha();
            } else {
                // Para cualquier otro síntoma
                if (this.checked) {
                    noSymptomsCheckbox.checked = false;
                    handleNoSymptomsCheckbox();
                }
                checkIfShowNyha();
            }
        });
    });
    
    // Agregar event listeners a cada checkbox de ECG
    ecgCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            if (this === normalSinusCheckbox) {
                handleNormalSinusCheckbox();
            } else if (this.checked) {
                // Si marcamos otro checkbox de ECG, desmarcamos "Normal sinus rhythm"
                normalSinusCheckbox.checked = false;
                handleNormalSinusCheckbox();
            }
        });
    });
    
    // Inicialización
    handleNoSymptomsCheckbox();
    handleNormalSinusCheckbox();
}