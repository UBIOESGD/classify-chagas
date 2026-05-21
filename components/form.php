<!-- FORM -->

<div
    class="container toggable mx-auto mt-10 mb-10 p-8 bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-900 dark:to-gray-800 lg:rounded-2xl shadow-2xl lg:max-w-3xl xl:max-w-4xl border border-gray-200 dark:border-gray-700">
    <h2 class="text-[#ff8100] dark:text-orange-500 text-4xl font-semibold mb-6 text-center tracking-tight"
        data-i18n="form_title">-</h2>

    <div
        class="flex bg-gradient-to-r from-red-100 to-red-200 dark:from-red-900/30 dark:to-red-800/30 border-l-4 border-red-600 dark:border-red-500 rounded-xl p-4 mb-8 mt-6 shadow-md backdrop-blur-sm">
        <p class="m-3 me-4 text-lg text-center">⚠️​</p>
        <p id="inform" class="text-gray-800 dark:text-gray-200 mt-2 mb-2 text-sm font-medium leading-relaxed"
            data-i18n="form_info">-</p>
    </div>

    <form action="index.php" method="POST" class="space-y-7">

        <div id="symptoms"
            class="form-container bg-white dark:bg-gray-800 p-6 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 hover:shadow-xl transition-all duration-300">
            <label id="marker"
                class="block font-medium text-[#ff8100] dark:text-orange-500 text-xl pb-4 border-b-2 border-orange-200 dark:border-orange-900 mb-4"
                data-i18n="symptoms_label">Symptoms:</label>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                <label
                    class="flex items-center space-x-2 cursor-pointer hover:bg-orange-50 dark:hover:bg-gray-700 p-2 rounded-lg transition-colors"><input
                        type="checkbox" name="symptoms[]" value="no-symptoms" class="accent-orange-500 w-4 h-4"> <span
                        class="font-bold dark:text-white text-sm" data-i18n="no_symptoms">No symptoms</span></label>
                <label
                    class="flex items-center space-x-2 cursor-pointer hover:bg-orange-50 dark:hover:bg-gray-700 p-2 rounded-lg transition-colors"><input
                        type="checkbox" name="symptoms[]" value="no-chf" class="accent-orange-500 w-4 h-4"> <span
                        class="dark:text-white text-sm" data-i18n="dizziness">Dizziness</span></label>
                <label
                    class="flex items-center space-x-2 cursor-pointer hover:bg-orange-50 dark:hover:bg-gray-700 p-2 rounded-lg transition-colors"><input
                        type="checkbox" name="symptoms[]" value="no-chf" class="accent-orange-500 w-4 h-4"> <span
                        class="dark:text-white text-sm" data-i18n="syncope">Syncope</span></label>
                <label
                    class="flex items-center space-x-2 cursor-pointer hover:bg-orange-50 dark:hover:bg-gray-700 p-2 rounded-lg transition-colors"><input
                        type="checkbox" name="symptoms[]" value="no-chf" class="accent-orange-500 w-4 h-4"> <span
                        class="dark:text-white text-sm" data-i18n="palpitations">Palpitations</span></label>
                <label
                    class="flex items-center space-x-2 cursor-pointer hover:bg-orange-50 dark:hover:bg-gray-700 p-2 rounded-lg transition-colors"><input
                        type="checkbox" name="symptoms[]" value="chf" class="accent-orange-500 w-4 h-4"> <span
                        class="dark:text-white text-sm" data-i18n="peripheral_edema">Peripheral Edema
                        (CHF)</span></label>
                <label
                    class="flex items-center space-x-2 cursor-pointer hover:bg-orange-50 dark:hover:bg-gray-700 p-2 rounded-lg transition-colors"><input
                        type="checkbox" name="symptoms[]" value="chf" class="accent-orange-500 w-4 h-4"> <span
                        class="dark:text-white text-sm" data-i18n="wheezing">Wheezing (CHF)</span></label>
                <label
                    class="flex items-center space-x-2 cursor-pointer hover:bg-orange-50 dark:hover:bg-gray-700 p-2 rounded-lg transition-colors"><input
                        type="checkbox" name="symptoms[]" value="chf" class="accent-orange-500 w-4 h-4"> <span
                        class="dark:text-white text-sm" data-i18n="fatigue">Fatigue (CHF)</span></label>
                <label
                    class="flex items-center space-x-2 cursor-pointer hover:bg-orange-50 dark:hover:bg-gray-700 p-2 rounded-lg transition-colors"><input
                        type="checkbox" name="symptoms[]" value="chf" class="accent-orange-500 w-4 h-4"> <span
                        class="dark:text-white text-sm" data-i18n="abdominal_distention">Abdominal Distention
                        (CHF)</span></label>
                <label
                    class="flex items-center space-x-2 cursor-pointer hover:bg-orange-50 dark:hover:bg-gray-700 p-2 rounded-lg transition-colors"><input
                        type="checkbox" name="symptoms[]" value="chf" class="accent-orange-500 w-4 h-4"> <span
                        class="dark:text-white text-sm" data-i18n="weight_gain">Weight Gain (CHF)</span></label>
                <label
                    class="flex items-center space-x-2 cursor-pointer hover:bg-orange-50 dark:hover:bg-gray-700 p-2 rounded-lg transition-colors"><input
                        type="checkbox" name="symptoms[]" value="chf" class="accent-orange-500 w-4 h-4"> <span
                        class="dark:text-white text-sm" data-i18n="dyspnea">Dyspnea (CHF)</span></label>
                <label
                    class="flex items-center space-x-2 cursor-pointer hover:bg-orange-50 dark:hover:bg-gray-700 p-2 rounded-lg transition-colors"><input
                        type="checkbox" name="symptoms[]" value="no-chf" class="accent-orange-500 w-4 h-4"> <span
                        class="dark:text-white text-sm" data-i18n="chest_pain">Chest Pain</span></label>
            </div>
            <div id="required_text" class="mt-6 font-semibold text-red-600 dark:text-red-400 hidden">
                <label data-i18n="required_text">* This field is required.</label>
            </div>
        </div>

        <div
            class="form-container bg-white dark:bg-gray-800 p-6 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 hover:shadow-xl transition-all duration-300">
            <label id="marker"
                class="block font-medium text-[#ff8100] dark:text-orange-500 text-xl pb-4 border-b-2 border-orange-200 dark:border-orange-900 mb-4"
                data-i18n="ecg_label">ECG / Holter Findings:</label>
            <div class="grid sm:grid-cols-2 gap-4">
                <label
                    class="flex items-center space-x-2 cursor-pointer hover:bg-orange-50 dark:hover:bg-gray-700 p-2 rounded-lg transition-colors"><input
                        type="checkbox" name="ecg[]" value="normal" class="accent-orange-500 w-4 h-4"> <span
                        class="font-bold dark:text-white text-sm" data-i18n="normal_sinus">Normal sinus
                        rythm</span></label>
                <label
                    class="flex items-center space-x-2 cursor-pointer hover:bg-orange-50 dark:hover:bg-gray-700 p-2 rounded-lg transition-colors"><input
                        type="checkbox" name="ecg[]" value="sinus_brad" class="accent-orange-500 w-4 h-4"> <span
                        class="dark:text-white text-sm" data-i18n="sinus_brad">Sinus bradycardia (Heart rate > 40
                        bpm)</span></label>
                <label
                    class="flex items-center space-x-2 cursor-pointer hover:bg-orange-50 dark:hover:bg-gray-700 p-2 rounded-lg transition-colors"><input
                        type="checkbox" name="ecg[]" value="heart_rate_40" class="accent-orange-500 w-4 h-4"> <span
                        class="dark:text-white text-sm" data-i18n="heart_rate_40">Heart rate < 40 bpm</span></label>
                <label
                    class="flex items-center space-x-2 cursor-pointer hover:bg-orange-50 dark:hover:bg-gray-700 p-2 rounded-lg transition-colors"><input
                        type="checkbox" name="ecg[]" value="sinus_node" class="accent-orange-500 w-4 h-4"> <span
                        class="dark:text-white text-sm" data-i18n="sinus_node">Sinus node dysfunction</span></label>
                <label
                    class="flex items-center space-x-2 cursor-pointer hover:bg-orange-50 dark:hover:bg-gray-700 p-2 rounded-lg transition-colors"><input
                        type="checkbox" name="ecg[]" value="sinus_arrhythmia" class="accent-orange-500 w-4 h-4"> <span
                        class="dark:text-white text-sm" data-i18n="sinus_arrhythmia">Sinus arrhythmia
                        (non-respiratory)</span></label>
                <label
                    class="flex items-center space-x-2 cursor-pointer hover:bg-orange-50 dark:hover:bg-gray-700 p-2 rounded-lg transition-colors"><input
                        type="checkbox" name="ecg[]" value="sinus_tachycardia" class="accent-orange-500 w-4 h-4"> <span
                        class="dark:text-white text-sm" data-i18n="sinus_tachycardia">Sinus tachycardia</span></label>
                <label
                    class="flex items-center space-x-2 cursor-pointer hover:bg-orange-50 dark:hover:bg-gray-700 p-2 rounded-lg transition-colors"><input
                        type="checkbox" name="ecg[]" value="migratory_atrial" class="accent-orange-500 w-4 h-4"> <span
                        class="dark:text-white text-sm" data-i18n="migratory_atrial">Migratory atrial
                        pacemaker</span></label>
                <label
                    class="flex items-center space-x-2 cursor-pointer hover:bg-orange-50 dark:hover:bg-gray-700 p-2 rounded-lg transition-colors"><input
                        type="checkbox" name="ecg[]" value="af_flutter" class="accent-orange-500 w-4 h-4"> <span
                        class="dark:text-white text-sm" data-i18n="af_flutter">AF: Atrial fibrillation /
                        Flutter</span></label>
                <label
                    class="flex items-center space-x-2 cursor-pointer hover:bg-orange-50 dark:hover:bg-gray-700 p-2 rounded-lg transition-colors"><input
                        type="checkbox" name="ecg[]" value="pacemaker" class="accent-orange-500 w-4 h-4"> <span
                        class="dark:text-white text-sm" data-i18n="pacemaker">Pacemaker rhythm</span></label>
                <label
                    class="flex items-center space-x-2 cursor-pointer hover:bg-orange-50 dark:hover:bg-gray-700 p-2 rounded-lg transition-colors"><input
                        type="checkbox" name="ecg[]" value="ves" class="accent-orange-500 w-4 h-4"> <span
                        class="dark:text-white text-sm" data-i18n="ves">VES: Isolated monomorphic ventricular
                        extrasystoles</span></label>
                <label
                    class="flex items-center space-x-2 cursor-pointer hover:bg-orange-50 dark:hover:bg-gray-700 p-2 rounded-lg transition-colors"><input
                        type="checkbox" name="ecg[]" value="cva" class="accent-orange-500 w-4 h-4"> <span
                        class="dark:text-white text-sm sm:text-xs" data-i18n="cva">Ventricular arrhythmias (polymorphic/
                        repetitive ventricular extrasystoles, nonsustained/sustained ventricular tachycardia or
                        ventricular fibrillation)</span></label>
                <label
                    class="flex items-center space-x-2 cursor-pointer hover:bg-orange-50 dark:hover:bg-gray-700 p-2 rounded-lg transition-colors"><input
                        type="checkbox" name="ecg[]" value="first_degree_avb" class="accent-orange-500 w-4 h-4"> <span
                        class="dark:text-white text-sm" data-i18n="first_degree_avb">AVB: First degree atrioventricular
                        block</span></label>
                <label
                    class="flex items-center space-x-2 cursor-pointer hover:bg-orange-50 dark:hover:bg-gray-700 p-2 rounded-lg transition-colors"><input
                        type="checkbox" name="ecg[]" value="irbb" class="accent-orange-500 w-4 h-4"> <span
                        class="dark:text-white text-sm" data-i18n="irbb">IRBB: Incomplete right bundle branch
                        block</span></label>
                <label
                    class="flex items-center space-x-2 cursor-pointer hover:bg-orange-50 dark:hover:bg-gray-700 p-2 rounded-lg transition-colors"><input
                        type="checkbox" name="ecg[]" value="lafb" class="accent-orange-500 w-4 h-4"> <span
                        class="dark:text-white text-sm" data-i18n="lafb">LAFB: Left anterior fascicular
                        block</span></label>
                <label
                    class="flex items-center space-x-2 cursor-pointer hover:bg-orange-50 dark:hover:bg-gray-700 p-2 rounded-lg transition-colors"><input
                        type="checkbox" name="ecg[]" value="other_avb" class="accent-orange-500 w-4 h-4"> <span
                        class="dark:text-white text-sm" data-i18n="other_avb">Complete or 2nd degree AVB</span></label>
                <label
                    class="flex items-center space-x-2 cursor-pointer hover:bg-orange-50 dark:hover:bg-gray-700 p-2 rounded-lg transition-colors"><input
                        type="checkbox" name="ecg[]" value="bbb" class="accent-orange-500 w-4 h-4"> <span
                        class="dark:text-white text-sm" data-i18n="bbb">Complete right/left bundle branch
                        block</span></label>
                <label
                    class="flex items-center space-x-2 cursor-pointer hover:bg-orange-50 dark:hover:bg-gray-700 p-2 rounded-lg transition-colors"><input
                        type="checkbox" name="ecg[]" value="st_t_changes" class="accent-orange-500 w-4 h-4"> <span
                        class="dark:text-white text-sm" data-i18n="st_t_changes">Non-specific ST-T
                        changes</span></label>
                <label
                    class="flex items-center space-x-2 cursor-pointer hover:bg-orange-50 dark:hover:bg-gray-700 p-2 rounded-lg transition-colors"><input
                        type="checkbox" name="ecg[]" value="t_changes" class="accent-orange-500 w-4 h-4"> <span
                        class="dark:text-white text-sm" data-i18n="t_changes">T changes</span></label>
                <label
                    class="flex items-center space-x-2 cursor-pointer hover:bg-orange-50 dark:hover:bg-gray-700 p-2 rounded-lg transition-colors"><input
                        type="checkbox" name="ecg[]" value="low_voltage" class="accent-orange-500 w-4 h-4"> <span
                        class="dark:text-white text-sm" data-i18n="low_voltage">Low voltage</span></label>
                <label
                    class="flex items-center space-x-2 cursor-pointer hover:bg-orange-50 dark:hover:bg-gray-700 p-2 rounded-lg transition-colors"><input
                        type="checkbox" name="ecg[]" value="inactive_areas" class="accent-orange-500 w-4 h-4"> <span
                        class="dark:text-white text-sm" data-i18n="inactive_areas">Electrically inactive
                        areas</span></label>
                <label
                    class="flex items-center space-x-2 cursor-pointer hover:bg-orange-50 dark:hover:bg-gray-700 p-2 rounded-lg transition-colors"><input
                        type="checkbox" name="ecg[]" value="qrs_deviation_left" class="accent-orange-500 w-4 h-4"> <span
                        class="dark:text-white text-sm" data-i18n="qrs_deviation_left">QRS axis deviation to the left
                        </span></label>
            </div>
        </div>

        <div
            class="form-container bg-white dark:bg-gray-800 p-6 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 hover:shadow-xl transition-all duration-300">
            <label for="xray" id="marker"
                class="block font-medium text-[#ff8100] dark:text-orange-500 text-xl pb-4 border-b-2 border-orange-200 dark:border-orange-900 mb-4"
                data-i18n="xray_label">X-Ray:</label>
            <select id="xray" name="xray"
                class="w-full p-3 border-2 border-orange-300 dark:border-orange-700 rounded-lg bg-gray-50 dark:bg-gray-700 dark:text-white focus:border-orange-500 focus:ring-2 focus:ring-orange-200 dark:focus:ring-orange-900 transition-all outline-none cursor-pointer">
                <option disabled selected value data-i18n="select_opt">-- select an option --</option>
                <option value="normal" data-i18n="select_xray_normal">Normal</option>
                <option value="cardiomegaly" data-i18n="select_xray_cardiomegaly">Mild/Moderate Cardiomegaly</option>
            </select>
        </div>

        <div
            class="form-container bg-white dark:bg-gray-800 p-6 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 hover:shadow-xl transition-all duration-300">
            <div class="pb-4 border-b-2 border-orange-200 dark:border-orange-900 mb-4">
                <label for="ecocardio" id="marker"
                    class="font-medium text-[#ff8100] dark:text-orange-500 text-xl group relative inline-flex items-center">
                    <span data-i18n="eco_label">Ecocardiography:</span>
                    <span
                        class="ml-2 inline-flex items-center justify-center w-5 h-5 text-xs font-bold text-[#ff8100] dark:text-[#ff8100] border-2 border-[#ff8100] dark:border-[#ff8100] rounded-full cursor-help">i</span>
                    <span
                        class="invisible group-hover:visible opacity-0 group-hover:opacity-100 transition-opacity duration-300 absolute left-0 top-full mt-2 w-64 bg-gray-800 dark:bg-gray-700 text-white text-sm rounded-lg p-3 shadow-xl z-10"
                        data-i18n="eco_note">Select 'Abnormal' only if there are pathological findings in addition to a
                        reduced LVEF.</span>
                </label>
            </div>
            <select id="ecocardio" name="ecocardio"
                class="w-full p-3 border-2 border-orange-300 dark:border-orange-700 rounded-lg bg-gray-50 dark:bg-gray-700 dark:text-white focus:border-orange-500 focus:ring-2 focus:ring-orange-200 dark:focus:ring-orange-900 transition-all outline-none cursor-pointer">
                <option disabled selected value data-i18n="select_opt">-- select an option --</option>
                <option value="normal" data-i18n="select_eco_normal">Normal</option>
                <option value="abnormal" data-i18n="select_eco_abnormal">Abnormal</option>
            </select>
        </div>

        <div
            class="form-container bg-white dark:bg-gray-800 p-6 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 hover:shadow-xl transition-all duration-300">
            <label for="lvef" id="marker"
                class="block font-medium text-[#ff8100] dark:text-orange-500 text-xl pb-4 border-b-2 border-orange-200 dark:border-orange-900 mb-4"
                data-i18n="lvef_label">LVEF (%):</label>
            <input type="number" name="lvef"
                class="w-full p-3 border-2 border-orange-300 dark:border-orange-700 rounded-lg bg-gray-50 dark:bg-gray-700 dark:text-white focus:border-orange-500 focus:ring-2 focus:ring-orange-200 dark:focus:ring-orange-900 transition-all outline-none"
                placeholder="% (1-100)" min="1" max="100">
        </div>

        <div
            class="form-container bg-white dark:bg-gray-800 p-6 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 hover:shadow-xl transition-all duration-300">
            <label for="mri" id="marker"
                class="block font-medium text-[#ff8100] dark:text-orange-500 text-xl pb-4 border-b-2 border-orange-200 dark:border-orange-900 mb-4"
                data-i18n="mri_label">Cardiac MRI:</label>
            <select id="mri" name="mri"
                class="w-full p-3 border-2 border-orange-300 dark:border-orange-700 rounded-lg bg-gray-50 dark:bg-gray-700 dark:text-white focus:border-orange-500 focus:ring-2 focus:ring-orange-200 dark:focus:ring-orange-900 transition-all outline-none cursor-pointer">
                <option disabled selected value data-i18n="select_opt">-- select an option --</option>
                <option value="normal" data-i18n="select_mri_normal">Normal</option>
                <option value="myocardial-f" data-i18n="select_mri_fibrosis">Myocardial fibrosis</option>
            </select>
        </div>

        <div class="pt-4">
            <input type="hidden" id="action" name="action" value="classificationSubmit">
            <button disabled id="submit" type="submit"
                class="w-full bg-[#ff8100] disabled:bg-orange-200 text-white font-bold text-lg p-4 rounded-xl shadow-lg hover:shadow-2xl disabled:shadow-none transition-all duration-300 transform hover:scale-[1.01] active:scale-[0.99]"
                data-i18n="send_button">Classify</button>
        </div>

    </form>
</div>