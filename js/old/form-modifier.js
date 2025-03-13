// // FORM MODIFIER

// // Event listener for content loaded
// document.addEventListener("DOMContentLoaded", function () {

//     // Attributes
//     const symptomsDiv = document.querySelector("#symptoms");
//     const symptomsCheckboxes = document.querySelectorAll("input[name='symptoms[]']");
//     const ecgCheckboxes = document.querySelectorAll("input[name='ecg[]']");
//     const noSymptomsCheckbox = document.querySelector("input[value='no-symptoms']");
//     const normalEcgCheckbox = document.querySelector("input[value='normal']");
//     let nyhaFieldContainer = null; 
//     const isDark = html.classList.contains('dark');

//     /**
//      * Function that checks if one of the "symptoms" checked is a symptom
//      * for CHF and activates/deactivates NYHA field.
//      */
//     function checkForCHFsymptoms() {
//         const hasCHF = Array.from(symptomsCheckboxes).some(checkbox => checkbox.checked && checkbox.value === "chf")
//         if (hasCHF) {
//             addNYHAField();
//         } else {
//             removeNYHAField();
//         }
//     }

//     /**
//      * Function to handle the "No symptoms" checkbox
//      */
//     function handleNoSymptoms() {
//         if (noSymptomsCheckbox.checked) {
//             // Disable and uncheck all other symptom checkboxes
//             symptomsCheckboxes.forEach(checkbox => {
//                 if (checkbox !== noSymptomsCheckbox) {
//                     checkbox.checked = false;
//                     checkbox.parentElement.classList = "hidden";
//                 }
//             });
//             // Remove NYHA field if present
//             removeNYHAField();
//         } else {
//             // Re-enable all symptom checkboxes
//             symptomsCheckboxes.forEach(checkbox => {
//                 if (checkbox !== noSymptomsCheckbox) {
//                     checkbox.parentElement.classList = isDark ? "block items-center text-white" : "block items-center" ;
//                 }
//             });
//         }
//     }

//     /**
//      * Function to handle the "Normal sinus rhythm" checkbox
//      */
//     function handleNormalEcg() {
//         if (normalEcgCheckbox.checked) {
//             // Disable and uncheck all other ECG checkboxes
//             ecgCheckboxes.forEach(checkbox => {
//                 if (checkbox !== normalEcgCheckbox) {
//                     checkbox.checked = false;
//                     checkbox.parentElement.classList = "hidden";
//                 }
//             });
//         } else {
//             // Re-enable all ECG checkboxes
//             ecgCheckboxes.forEach(checkbox => {
//                 if (checkbox !== normalEcgCheckbox) {
//                     checkbox.parentElement.classList = isDark ? "flex items-center space-x-2 text-white" : "block items-center text-gray-800" ;
//                 }
//             });
//         }
//     }

//     /**
//      * Adds the NYHA classification field into the form.
//      */
//     function addNYHAField() {
//         if (nyhaFieldContainer) return; 
//         nyhaFieldContainer = document.createElement("div");
        
//         // Use window.getCurrentTheme() to determine current theme
//         const isDark = window.getCurrentTheme ? window.getCurrentTheme() : false;
        
//         // Adds the same classes as other form containers for consistent styling
//         nyhaFieldContainer.className = isDark 
//             ? "form-container bg-gray-700 p-4 rounded-md shadow" 
//             : "form-container bg-white p-4 rounded-md shadow";
        
//         nyhaFieldContainer.innerHTML = isDark ? `
//             <label for="nyha" id="marker" class="block font-bold text-orange-400 underline pb-2">NYHA:</label>
//             <select id="nyha" name="nyha" class="w-full p-2 border rounded bg-gray-50">
//                 <option disabled selected value>-- select an option --</option>
//                 <option value="nyha1">Without any restrictions for physical activity.</option>
//                 <option value="nyha2">Light restriction/s for physical activity.</option>
//                 <option value="nyha3">Heavy restriction/s for physical activity.</option>
//                 <option value="nyha4">Total inability to maintain physical activity of any kind.</option>
//             </select>
//         `: 
//             `
//             <label for="nyha" id="marker" class="block font-bold text-orange-600 underline pb-2">NYHA:</label>
//             <select id="nyha" name="nyha" class="w-full p-2 border rounded bg-gray-50">
//                 <option disabled selected value>-- select an option --</option>
//                 <option value="nyha1">Without any restrictions for physical activity.</option>
//                 <option value="nyha2">Light restriction/s for physical activity.</option>
//                 <option value="nyha3">Heavy restriction/s for physical activity.</option>
//                 <option value="nyha4">Total inability to maintain physical activity of any kind.</option>
//             </select>
//             `
//         ;
//         symptomsDiv.insertAdjacentElement("afterend", nyhaFieldContainer);
//     }

//     /**
//      * Removes the NYHA classification field from the form.
//      */
//     function removeNYHAField() {
//         if (nyhaFieldContainer) {
//             nyhaFieldContainer.remove();
//             nyhaFieldContainer = null;
//         }
//     }

//     // Initialize the state of the form
//     handleNoSymptoms();
//     handleNormalEcg();

//     // Add event listeners
//     noSymptomsCheckbox.addEventListener("change", handleNoSymptoms);
//     normalEcgCheckbox.addEventListener("change", handleNormalEcg);

//     // We are constantly checking if the checkbox values change for activation/deactivation
//     symptomsCheckboxes.forEach(checkbox => {
//         checkbox.addEventListener("change", function() {
//             // If any other symptom is checked, uncheck "No symptoms"
//             if (checkbox !== noSymptomsCheckbox && checkbox.checked) {
//                 noSymptomsCheckbox.checked = false;
//                 handleNoSymptoms(); // Show all other checkboxes
//             }
//             checkForCHFsymptoms();
//         });
//     });

//     // Add event listeners for ECG checkboxes
//     ecgCheckboxes.forEach(checkbox => {
//         checkbox.addEventListener("change", function() {
//             // If any other ECG finding is checked, uncheck "Normal sinus rhythm"
//             if (checkbox !== normalEcgCheckbox && checkbox.checked) {
//                 normalEcgCheckbox.checked = false;
//                 handleNormalEcg(); // Show all other checkboxes
//             }
//         });
//     });

// });