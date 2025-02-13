document.addEventListener("DOMContentLoaded", function () {
    const chfSymptoms = ["edema", "wheezings", "fatigue", "distention", "weightgain", "dyspnea"]; // Síntomas CHF
    const form = document.querySelector("form");
    const symptomsCheckboxes = document.querySelectorAll("input[name='symptoms[]']");
    let nyhaFieldContainer = null; // Contenedor para el campo NYHA

    function checkForCHFsymptoms() {
        const checkedSymptoms = Array.from(symptomsCheckboxes)
            .filter(checkbox => checkbox.checked)
            .map(checkbox => checkbox.value);

        if (chfSymptoms.some(symptom => checkedSymptoms.includes(symptom))) {
            addNYHAField();
        } else {
            removeNYHAField();
        }
    }

    function addNYHAField() {
        if (nyhaFieldContainer) return; 

        nyhaFieldContainer = document.createElement("div");
        nyhaFieldContainer.classList.add("pt-3");
        nyhaFieldContainer.innerHTML = `
            <label for="nyha" class="block font-semibold text-black-800 pb-2">NYHA:</label>
            <select id="nyha" name="nyha" required class="w-full p-2 border border-orange-400 rounded">
                <option disabled selected value>-- select an option --</option>
                <option value="class1">Sin limitación para la actividad física.</option>
                <option value="class2">Ligera limitación para la actividad física.</option>
                <option value="class3">Marcada limitación para la actividad física.</option>
                <option value="class4">Incapacidad para mantener actividad física sin molestias.</option>
            </select>
        `;

        const submitContainer = form.querySelector("div.pt-3");

        form.insertBefore(nyhaFieldContainer, submitContainer);
    }

    function removeNYHAField() {
        if (nyhaFieldContainer) {
            nyhaFieldContainer.remove();
            nyhaFieldContainer = null;
        }
    }

    symptomsCheckboxes.forEach(checkbox => {
        checkbox.addEventListener("change", checkForCHFsymptoms);
    });
});
