<div class="container toggable mx-auto mt-10 mb-10 p-6 bg-gray-100 dark:bg-gray-800 rounded-lg shadow-md max-w-2xl">
    <h2 class="text-orange-600 text-3xl font-extrabold mb-4 text-center" data-i18n="form_title">Classification Form</h2>

    <div class="bg-red-300 border-l-8 border-red-600 rounded-md p-2 mb-7 mt-7">
        <p id="inform" class="text-grey-900 mt-4 mb-4 text-sm font-semibold italic" data-i18n="form_info"> Note: most of the next inputs are not required, so if they were not performed or do not have data, you can leave them blank. However, take in note that assumptions will be made for the classifications in some scenarios if not enough information is entered. Learn more about the assumptions <a href="/index.php?action=showForm">here</a>.</p>
    </div>
    
    <form action="index.php" method="POST" class="space-y-6">
        
        <div id="symptoms" class="form-container bg-white dark:bg-gray-700 p-4 rounded-md shadow">
            <label id="marker" class="block font-semibold text-orange-600 underline text-lg pb-2" data-i18n="symptoms_label">Symptoms:</label>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                <label class="block items-center"><input type="checkbox" name="symptoms[]" value="no-symptoms" class="accent-orange-500"> <span class="font-bold dark:text-white" data-i18n="no_symptoms">No symptoms</span></label>
                <label class="block items-center"><input type="checkbox" name="symptoms[]" value="no-chf" class="accent-orange-500"> <span class="dark:text-white" data-i18n="dizziness">Dizziness</span></label>
                <label class="block items-center"><input type="checkbox" name="symptoms[]" value="no-chf" class="accent-orange-500"> <span class="dark:text-white" data-i18n="syncope">Syncope</span></label>
                <label class="block items-center"><input type="checkbox" name="symptoms[]" value="no-chf" class="accent-orange-500"> <span class="dark:text-white" data-i18n="palpitations">Palpitations</span></label>
                <label class="block items-center"><input type="checkbox" name="symptoms[]" value="chf" class="accent-orange-500"> <span class="dark:text-white" data-i18n="peripheral_edema">Peripheral Edema (CHF)</span></label>
                <label class="block items-center"><input type="checkbox" name="symptoms[]" value="chf" class="accent-orange-500"> <span class="dark:text-white" data-i18n="wheezing">Wheezing (CHF)</span></label>
                <label class="block items-center"><input type="checkbox" name="symptoms[]" value="chf" class="accent-orange-500"> <span class="dark:text-white" data-i18n="fatigue">Fatigue (CHF)</span></label>
                <label class="block items-center"><input type="checkbox" name="symptoms[]" value="chf" class="accent-orange-500"> <span class="dark:text-white" data-i18n="abdominal_distention">Abdominal Distention (CHF)</span></label>
                <label class="block items-center"><input type="checkbox" name="symptoms[]" value="chf" class="accent-orange-500"> <span class="dark:text-white" data-i18n="weight_gain">Weight Gain (CHF)</span></label>
                <label class="block items-center"><input type="checkbox" name="symptoms[]" value="chf" class="accent-orange-500"> <span class="dark:text-white" data-i18n="dyspnea">Dyspnea (CHF)</span></label>
                <label class="block items-center"><input type="checkbox" name="symptoms[]" value="no-chf" class="accent-orange-500"> <span class="dark:text-white" data-i18n="chest_pain">Chest Pain</span></label>
            </div>
            <div id="required_text" class="mt-6 font-semibold text-red-600 hidden">
                <label data-i18n="required_text">* This field is required.</label>
            </div>
        </div>

        <div class="form-container bg-white dark:bg-gray-700 p-4 rounded-md shadow">
            <label id="marker" class="block font-semibold text-orange-600 underline text-lg pb-2" data-i18n="ecg_label">ECG / Holter Findings:</label>
            <div class="grid grid-cols-2 gap-3">
                <label class="block items-center"><input type="checkbox" name="ecg[]" value="normal" class="accent-orange-500"> <span class="font-bold dark:text-white" data-i18n="normal_sinus">Normal sinus rythm</span></label>
                <label class="block items-center"><input type="checkbox" name="ecg[]" value="sinus-brady" class="accent-orange-500"> <span class="dark:text-white" data-i18n="heart_rate_40">Heart rate < 40 bpm</span></label>
                <label class="block items-center"><input type="checkbox" name="ecg[]" value="sinus-node" class="accent-orange-500"> <span class="dark:text-white" data-i18n="sinus_node_dysfunction">Sinus node dysfunction</span></label>
                <label class="block items-center"><input type="checkbox" name="ecg[]" value="af" class="accent-orange-500"> <span class="dark:text-white" data-i18n="atrial_fibrillation">Atrial fibrillation</span></label>
                <label class="block items-center"><input type="checkbox" name="ecg[]" value="ves" class="accent-orange-500"> <span class="dark:text-white" data-i18n="extrasystoles">Polymorphic/repetitive ventricular extrasystoles</span></label>
                <label class="block items-center"><input type="checkbox" name="ecg[]" value="nsvt" class="accent-orange-500"> <span class="dark:text-white" data-i18n="nsvt">Non-sustained ventricular tachycardia (NSVT)</span></label>
                <label class="block items-center"><input type="checkbox" name="ecg[]" value="svt" class="accent-orange-500"> <span class="dark:text-white" data-i18n="svt">Sustained ventricular tachycardia (SVT)</span></label>
                <label class="block items-center"><input type="checkbox" name="ecg[]" value="avb" class="accent-orange-500"> <span class="dark:text-white" data-i18n="avb_2nd">Complete/2nd degree atrioventricular block (AVB)</span></label>
                <label class="block items-center"><input type="checkbox" name="ecg[]" value="rbbb" class="accent-orange-500"> <span class="dark:text-white" data-i18n="rbbb">Complete right bundle branch block (RBBB)</span></label>
                <label class="block items-center"><input type="checkbox" name="ecg[]" value="lbbb" class="accent-orange-500"> <span class="dark:text-white" data-i18n="lbbb">Left bundle branch block (LBBB)</span></label>
                <label class="block items-center"><input type="checkbox" name="ecg[]" value="t-changes" class="accent-orange-500"> <span class="dark:text-white" data-i18n="stt_changes">ST-T changes</span></label>
                <label class="block items-center"><input type="checkbox" name="ecg[]" value="inactive-zones" class="accent-orange-500"> <span class="dark:text-white" data-i18n="electrically_inactive_zones">Electrically inactive zones</span></label>
                <label class="block items-center"><input type="checkbox" name="ecg[]" value="sinus-brad" class="accent-orange-500"> <span class="dark:text-white" data-i18n="sinus_bradycardia">Sinus bradycardia</span></label>
                <label class="block items-center"><input type="checkbox" name="ecg[]" value="inactive-zones" class="accent-orange-500"> <span class="dark:text-white" data-i18n="avb_1st">1st degree atrioventicular block (AVB)</span></label>
                <label class="block items-center"><input type="checkbox" name="ecg[]" value="irbb" class="accent-orange-500"> <span class="dark:text-white" data-i18n="irbb">Incomplete right bundle branch block (IRBB)</span></label>
                <label class="block items-center"><input type="checkbox" name="ecg[]" value="lafb" class="accent-orange-500"> <span class="dark:text-white" data-i18n="lafb">Upper anterior fascicular block (LAFB)</span></label>
                <label class="block items-center"><input type="checkbox" name="ecg[]" value="no-t-changes" class="accent-orange-500"> <span class="dark:text-white" data-i18n="non_stt_changes">Non-specific ST-T changes</span></label>
                <label class="block items-center"><input type="checkbox" name="ecg[]" value="low-voltage" class="accent-orange-500"> <span class="dark:text-white" data-i18n="low_voltage">Low voltage</span></label>
            </div>
        </div>

        <div class="form-container bg-white dark:bg-gray-700 p-4 rounded-md shadow">
            <label for="xray" id="marker" class="block font-semibold text-orange-600 underline text-lg pb-2" data-i18n="xray_label">X-Ray:</label>
            <select id="xray" name="xray" class="w-full p-2 border border-orange-600 rounded bg-gray-50 dark:bg-gray-600 dark:text-white">
                <option disabled selected value data-i18n="select_opt">-- select an option --</option>
                <option value="normal" data-i18n="select_xray_normal">Normal</option>
                <option value="cardiomegaly" data-i18n="select_xray_cardiomegaly">Mild/Moderate Cardiomegaly</option>
            </select>
        </div>

        <div class="form-container bg-white dark:bg-gray-700 p-4 rounded-md shadow">
            <label for="ecocardio" id="marker" class="block font-semibold text-orange-600 underline text-lg pb-2" data-i18n="eco_label">Ecocardiography:</label>
            <select id="ecocardio" name="ecocardio" class="w-full p-2 border border-orange-600 rounded bg-gray-50 dark:bg-gray-600 dark:text-white">
                <option disabled selected value data-i18n="select_opt">-- select an option --</option>
                <option value="normal" data-i18n="select_eco_normal">Normal</option>
                <option value="abnormal" data-i18n="select_eco_abnormal">Abnormal</option>
            </select>
        </div>

        <div class="form-container bg-white dark:bg-gray-700 p-4 rounded-md shadow">
            <label for="lvef" id="marker" class="block font-semibold text-orange-600 underline text-lg pb-2" data-i18n="lvef_label">LVEF (%):</label>
            <input type="number" name="lvef" class="w-full p-2 border border-orange-600 rounded bg-gray-50 dark:bg-gray-600 dark:text-white" placeholder="% (1-100)" min="1" max="100">
        </div>

        <div class="form-container bg-white dark:bg-gray-700 p-4 rounded-md shadow">
            <label for="mri" id="marker" class="block font-semibold text-orange-600 underline text-lg pb-2" data-i18n="mri_label">Cardiac MRI:</label>
            <select id="mri" name="mri" class="w-full p-2 border border-orange-600 rounded bg-gray-50 dark:bg-gray-600 dark:text-white">
                <option disabled selected value data-i18n="select_opt">-- select an option --</option>
                <option value="normal" data-i18n="select_mri_normal">Normal</option>
                <option value="myocardial-f" data-i18n="select_mri_fibrosis">Myocardial fibrosis</option>
            </select>
        </div>

        <div class="pt-3">
            <input type="hidden" id="action" name="action" value="classificationSubmit">
            <button disabled id="submit" type="submit" class="w-full bg-orange-600 disabled:bg-orange-300 text-white p-3 rounded-lg transition duration-300" data-i18n="send_button">Send</button>
        </div>

    </form>
</div>