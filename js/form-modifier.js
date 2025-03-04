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
        nyhaFieldContainer.innerHTML = `
            <div class="form-container bg-white p-4 rounded-md shadow">
                <label for="nyha" id="marker" class="block font-semibold text-gray-800 mb-2">NYHA:</label>
                <select id="nyha" name="nyha" class="form-element w-full p-2 border border-orange-400 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-orange-300 dark:text-white">
                    <option disabled selected value>-- select an option --</option>
                    <option value="nyha1">Without any restrictions for physical activity.</option>
                    <option value="nyha2">Light restriction/s for physical activity.</option>
                    <option value="nyha3">Heavy restriction/s for physical activity.</option>
                    <option value="nyha4">Total inability to maintain physical activity of any kind.</option>
                </select>
            </div>
        `;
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
