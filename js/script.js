document.addEventListener('DOMContentLoaded', function() {
    // Crear el elemento NYHA oculto inicialmente
    const nyhaDiv = document.createElement('div');
    nyhaDiv.className = 'form-container bg-white p-4 rounded-md shadow mt-6';
    nyhaDiv.id = 'nyhaContainer';
    nyhaDiv.style.display = 'none';
    nyhaDiv.innerHTML = `
        <label for="nyha" id="marker" class="block font-semibold text-orange-600 underline text-lg pb-2">NYHA:</label>
        <select id="nyha" name="nyha" class="w-full p-2 border border-orange-600 rounded bg-gray-50">
            <option disabled selected value>-- select an option --</option>
            <option value="nyha1">Without any restrictions for physical activity.</option>
            <option value="nyha2">Light restriction/s for physical activity.</option>
            <option value="nyha3">Heavy restriction/s for physical activity.</option>
            <option value="nyha4">Total inability to maintain physical activity of any kind.</option>
        </select>
    `;
    
    // Insertar después del contenedor de síntomas
    const symptomsContainer = document.getElementById('symptoms');
    symptomsContainer.parentNode.insertBefore(nyhaDiv, symptomsContainer.nextSibling);
    
    // Obtener todos los checkboxes de síntomas
    const symptomCheckboxes = document.querySelectorAll('input[name="symptoms[]"]');
    const noSymptomsCheckbox = document.querySelector('input[name="symptoms[]"][value="no-symptoms"]');
    
    // Obtener todos los checkboxes de ECG
    const ecgCheckboxes = document.querySelectorAll('input[name="ecg[]"]');
    const normalSinusCheckbox = document.querySelector('input[name="ecg[]"][value="normal"]');
    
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
});