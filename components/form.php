<div class="container toggable mx-auto mt-10 mb-10 p-6 bg-gray-100 dark:bg-gray-800 rounded-lg shadow-md max-w-lg">
    <h2 class="text-orange-600 text-3xl font-extrabold mb-4 text-center" data-i18n="form_title">Classification Form</h2>
    <p id="inform" class="text-gray-800 dark:text-gray-200 mt-4 mb-6 text-sm font-semibold italic" data-i18n="form_info">* If any of the next inputs were not performed or do not have data, leave them blank.</p>

    <form action="index.php" method="POST" class="space-y-6">
        
        <div id="symptoms" class="form-container bg-white dark:bg-gray-700 p-4 rounded-md shadow">
            <label id="marker" class="block font-semibold text-orange-600 underline text-lg pb-2" data-i18n="symptoms_label">Symptoms:</label>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                <label class="block items-center"><input type="checkbox" name="symptoms[]" value="no-symptoms" class="accent-orange-500"> <span class="dark:text-white"><strong>No symptoms</strong></span></label>
                <label class="block items-center"><input type="checkbox" name="symptoms[]" value="no-chf" class="accent-orange-500"> <span class="dark:text-white">Dizziness</span></label>
                <label class="block items-center"><input type="checkbox" name="symptoms[]" value="no-chf" class="accent-orange-500"> <span class="dark:text-white">Syncope</span></label>
                <label class="block items-center"><input type="checkbox" name="symptoms[]" value="no-chf" class="accent-orange-500"> <span class="dark:text-white">Palpitations</span></label>
                <label class="block items-center"><input type="checkbox" name="symptoms[]" value="chf" class="accent-orange-500"> <span class="dark:text-white">Peripheral Edema (CHF)</span></label>
                <label class="block items-center"><input type="checkbox" name="symptoms[]" value="chf" class="accent-orange-500"> <span class="dark:text-white">Wheezing (CHF)</span></label>
                <label class="block items-center"><input type="checkbox" name="symptoms[]" value="chf" class="accent-orange-500"> <span class="dark:text-white">Fatigue (CHF)</span></label>
                <label class="block items-center"><input type="checkbox" name="symptoms[]" value="chf" class="accent-orange-500"> <span class="dark:text-white">Abdominal Distention (CHF)</span></label>
                <label class="block items-center"><input type="checkbox" name="symptoms[]" value="chf" class="accent-orange-500"> <span class="dark:text-white">Weight Gain (CHF)</span></label>
                <label class="block items-center"><input type="checkbox" name="symptoms[]" value="chf" class="accent-orange-500"> <span class="dark:text-white">Dyspnea (CHF)</span></label>
                <label class="block items-center"><input type="checkbox" name="symptoms[]" value="no-chf" class="accent-orange-500"> <span class="dark:text-white">Chest Pain</span></label>
            </div>
        </div>

        <div class="form-container bg-white dark:bg-gray-700 p-4 rounded-md shadow">
            <label id="marker" class="block font-semibold text-orange-600 underline text-lg pb-2" data-i18n="ecg_label">ECG / Holter Findings:</label>
            <div class="grid grid-cols-2 gap-3">
                <label class="block items-center"><input type="checkbox" name="ecg[]" value="normal" class="accent-orange-500"> <span class="dark:text-white"><strong>Normal sinus rythm</strong></span></label>
                <label class="block items-center"><input type="checkbox" name="ecg[]" value="sinus-brady" class="accent-orange-500"> <span class="dark:text-white">Heart rate < 40 bpm</span></label>
                <label class="block items-center"><input type="checkbox" name="ecg[]" value="sinus-node" class="accent-orange-500"> <span class="dark:text-white">Sinus node dysfunction</span></label>
                <label class="block items-center"><input type="checkbox" name="ecg[]" value="af" class="accent-orange-500"> <span class="dark:text-white">Atrial fibrillation</span></label>
                <label class="block items-center"><input type="checkbox" name="ecg[]" value="ves" class="accent-orange-500"> <span class="dark:text-white">Polymorphic/repetitive ventricular extrasystoles</span></label>
                <label class="block items-center"><input type="checkbox" name="ecg[]" value="nsvt" class="accent-orange-500"> <span class="dark:text-white">Non-sustained ventricular tachycardia (NSVT)</span></label>
                <label class="block items-center"><input type="checkbox" name="ecg[]" value="svt" class="accent-orange-500"> <span class="dark:text-white">Sustained ventricular tachycardia (SVT)</span></label>
                <label class="block items-center"><input type="checkbox" name="ecg[]" value="avb" class="accent-orange-500"> <span class="dark:text-white">Complete/2nd degree atrioventricular block (AVB)</span></label>
                <label class="block items-center"><input type="checkbox" name="ecg[]" value="rbbb" class="accent-orange-500"> <span class="dark:text-white">Complete right bundle branch block (RBBB)</span></label>
                <label class="block items-center"><input type="checkbox" name="ecg[]" value="lbbb" class="accent-orange-500"> <span class="dark:text-white">Left bundle branch block (LBBB)</span></label>
                <label class="block items-center"><input type="checkbox" name="ecg[]" value="t-changes" class="accent-orange-500"> <span class="dark:text-white">ST-T changes</span></label>
                <label class="block items-center"><input type="checkbox" name="ecg[]" value="inactive-zones" class="accent-orange-500"> <span class="dark:text-white">Electrically inactive zones</span></label>
                <label class="block items-center"><input type="checkbox" name="ecg[]" value="sinus-brad" class="accent-orange-500"> <span class="dark:text-white">Sinus bradycardia</span></label>
                <label class="block items-center"><input type="checkbox" name="ecg[]" value="inactive-zones" class="accent-orange-500"> <span class="dark:text-white">1st degree atrioventicular block (AVB)</span></label>
                <label class="block items-center"><input type="checkbox" name="ecg[]" value="irbb" class="accent-orange-500"> <span class="dark:text-white">Incomplete right bundle branch block (IRBB)</span></label>
                <label class="block items-center"><input type="checkbox" name="ecg[]" value="lafb" class="accent-orange-500"> <span class="dark:text-white">Upper anterior fascicular block (LAFB)</span></label>
                <label class="block items-center"><input type="checkbox" name="ecg[]" value="no-t-changes" class="accent-orange-500"> <span class="dark:text-white">Non-specific ST-T changes</span></label>
                <label class="block items-center"><input type="checkbox" name="ecg[]" value="low-voltage" class="accent-orange-500"> <span class="dark:text-white">Low voltage</span></label>
            </div>
        </div>

        <div class="form-container bg-white dark:bg-gray-700 p-4 rounded-md shadow">
            <label for="xray" id="marker" class="block font-semibold text-orange-600 underline text-lg pb-2" data-i18n="xray_label">X-Ray:</label>
            <select id="xray" name="xray" class="w-full p-2 border border-orange-600 rounded bg-gray-50 dark:bg-gray-600 dark:text-white">
                <option disabled selected value>-- select an option --</option>
                <option value="normal">Normal</option>
                <option value="cardiomegaly">Mild/Moderate Cardiomegaly</option>
            </select>
        </div>

        <div class="form-container bg-white dark:bg-gray-700 p-4 rounded-md shadow">
            <label for="ecocardio" id="marker" class="block font-semibold text-orange-600 underline text-lg pb-2" data-i18n="eco_label">Ecocardiography:</label>
            <select id="ecocardio" name="ecocardio" class="w-full p-2 border border-orange-600 rounded bg-gray-50 dark:bg-gray-600 dark:text-white">
                <option disabled selected value>-- select an option --</option>
                <option value="normal">Normal</option>
                <option value="abnormal">Abnormal</option>
            </select>
        </div>

        <div class="form-container bg-white dark:bg-gray-700 p-4 rounded-md shadow">
            <label for="lvef" id="marker" class="block font-semibold text-orange-600 underline text-lg pb-2" data-i18n="lvef_label">LVEF (%):</label>
            <input type="number" name="lvef" class="w-full p-2 border border-orange-600 rounded bg-gray-50 dark:bg-gray-600 dark:text-white" placeholder="Enter LVEF% (1-100)" min="1" max="100">
        </div>

        <div class="form-container bg-white dark:bg-gray-700 p-4 rounded-md shadow">
            <label for="mri" id="marker" class="block font-semibold text-orange-600 underline text-lg pb-2" data-i18n="mri_label">Cardiac MRI:</label>
            <select id="mri" name="mri" class="w-full p-2 border border-orange-600 rounded bg-gray-50 dark:bg-gray-600 dark:text-white">
                <option disabled selected value>-- select an option --</option>
                <option value="normal">Normal</option>
                <option value="myocardial-f">Myocardial fibrosis</option>
            </select>
        </div>

        <div class="pt-3">
            <input type="hidden" id="action" name="action" value="classificationSubmit">
            <button type="submit" class="w-full bg-orange-600 text-white p-3 rounded-lg hover:bg-orange-700 transition duration-300" data-i18n="send_button">Send</button>
        </div>

    </form>
</div>