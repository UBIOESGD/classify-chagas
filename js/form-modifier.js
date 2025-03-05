// FORM MODIFIER

// Event listener for content loaded
document.addEventListener("DOMContentLoaded", function () {

    // Attributes
    const symptomsDiv = document.querySelector("#symptoms");
    const symptomsCheckboxes = document.querySelectorAll("input[name='symptoms[]']");
    let nyhaFieldContainer = null; 

    /**
     * Function that checks if one of the "symptoms" checked is a symptom
     * for CHF and activates/deactivates NYHA field.
     */
    function checkForCHFsymptoms() {
        const hasCHF = Array.from(symptomsCheckboxes).some(checkbox => checkbox.checked && checkbox.value === "chf")
        if (hasCHF) {
            addNYHAField();
        } else {
            removeNYHAField();
        }
    }

    /**
     * Adds the NYHA classification field into the form.
     */
    function addNYHAField() {
        if (nyhaFieldContainer) return; 
        nyhaFieldContainer = document.createElement("div");
        
        // Use window.getCurrentTheme() to determine current theme
        const isDark = window.getCurrentTheme ? window.getCurrentTheme() : false;
        
        // Adds the same classes as other form containers for consistent styling
        nyhaFieldContainer.className = isDark 
            ? "form-container bg-gray-700 p-4 rounded-md shadow" 
            : "form-container bg-white p-4 rounded-md shadow";
        
        nyhaFieldContainer.innerHTML = isDark ? `
            <label for="nyha" id="marker" class="block font-bold text-orange-400 underline pb-2">NYHA:</label>
            <select id="nyha" name="nyha" class="w-full p-2 border rounded bg-gray-50">
                <option disabled selected value>-- select an option --</option>
                <option value="nyha1">Without any restrictions for physical activity.</option>
                <option value="nyha2">Light restriction/s for physical activity.</option>
                <option value="nyha3">Heavy restriction/s for physical activity.</option>
                <option value="nyha4">Total inability to maintain physical activity of any kind.</option>
            </select>
        `: 
            `
            <label for="nyha" id="marker" class="block font-bold text-orange-600 underline pb-2">NYHA:</label>
            <select id="nyha" name="nyha" class="w-full p-2 border rounded bg-gray-50">
                <option disabled selected value>-- select an option --</option>
                <option value="nyha1">Without any restrictions for physical activity.</option>
                <option value="nyha2">Light restriction/s for physical activity.</option>
                <option value="nyha3">Heavy restriction/s for physical activity.</option>
                <option value="nyha4">Total inability to maintain physical activity of any kind.</option>
            </select>
            `
        ;
        symptomsDiv.insertAdjacentElement("afterend", nyhaFieldContainer);
    }

    /**
     * Removes the NYHA classification field from the form.
     */
    function removeNYHAField() {
        if (nyhaFieldContainer) {
            nyhaFieldContainer.remove();
            nyhaFieldContainer = null;
        }
    }

    // We are constantly checking if the checkbox values change for activation/deactivation
    symptomsCheckboxes.forEach(checkbox => {
        checkbox.addEventListener("change", checkForCHFsymptoms);
    });

});