<div class="container toggable mx-auto mt-10 p-6 bg-gray-100 rounded-lg shadow-md max-w-lg">
    <h2 class="text-orange-600 text-3xl font-extrabold mb-4 text-center">Classification Form</h2>
    <p id="inform" class="text-gray-800 mt-4 mb-6 text-sm font-semibold italic">* If any of the next inputs were not performed or do not have data, leave them blank.</p>

    <form action="index.php" method="POST" class="space-y-6">
        
        <div id="symptoms" class="form-container bg-white p-4 rounded-md shadow">
            <label id="marker" class="block font-semibold text-orange-600 underline text-lg pb-2">Symptoms:</label>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                <label class="block items-center"><input type="checkbox" name="symptoms[]" value="no-symptoms" class="accent-orange-500"> <span><strong>No symptoms</strong></span></label>
                <label class="block items-center"><input type="checkbox" name="symptoms[]" value="no-chf" class="accent-orange-500"> <span>Dizziness</span></label>
                <label class="block items-center"><input type="checkbox" name="symptoms[]" value="no-chf" class="accent-orange-500"> <span>Syncope</span></label>
                <label class="block items-center"><input type="checkbox" name="symptoms[]" value="no-chf" class="accent-orange-500"> <span>Palpitations</span></label>
                <label class="block items-center"><input type="checkbox" name="symptoms[]" value="chf" class="accent-orange-500"> <span>Peripheral Edema (CHF)</span></label>
                <label class="block items-center"><input type="checkbox" name="symptoms[]" value="chf" class="accent-orange-500"> <span>Wheezing (CHF)</span></label>
                <label class="block items-center"><input type="checkbox" name="symptoms[]" value="chf" class="accent-orange-500"> <span>Fatigue (CHF)</span></label>
                <label class="block items-center"><input type="checkbox" name="symptoms[]" value="chf" class="accent-orange-500"> <span>Abdominal Distention (CHF)</span></label>
                <label class="block items-center"><input type="checkbox" name="symptoms[]" value="chf" class="accent-orange-500"> <span>Weight Gain (CHF)</span></label>
                <label class="block items-center"><input type="checkbox" name="symptoms[]" value="chf" class="accent-orange-500"> <span>Dyspnea (CHF)</span></label>
                <label class="block items-center"><input type="checkbox" name="symptoms[]" value="no-chf" class="accent-orange-500"> <span>Chest Pain</span></label>
            </div>
        </div>

        <div class="form-container bg-white p-4 rounded-md shadow">
            <label id="marker" class="block font-semibold text-orange-600 underline text-lg pb-2">ECG / Holter Findings:</label>
            <div class="grid grid-cols-2 gap-3">
                <label class="block items-center"><input type="checkbox" name="ecg[]" value="normal" class="accent-orange-500"> <span><strong>Normal sinus rythm</strong></span></label>
                <label class="block items-center"><input type="checkbox" name="ecg[]" value="sinus-brady" class="accent-orange-500"> <span>Heart rate < 40 bpm</span></label>
                <label class="block items-center"><input type="checkbox" name="ecg[]" value="sinus-node" class="accent-orange-500"> <span>Sinus node dysfunction</span></label>
                <label class="block items-center"><input type="checkbox" name="ecg[]" value="af" class="accent-orange-500"> <span>Atrial fibrillation</span></label>
                <label class="block items-center"><input type="checkbox" name="ecg[]" value="ves" class="accent-orange-500"> <span>Polymorphic/repetitive ventricular extrasystoles</span></label>
                <label class="block items-center"><input type="checkbox" name="ecg[]" value="nsvt" class="accent-orange-500"> Non-sustained ventricular tachycardia (NSVT)</label>
                <label class="block items-center"><input type="checkbox" name="ecg[]" value="svt" class="accent-orange-500"> Sustained ventricular tachycardia (SVT)</label>
                <label class="block items-center"><input type="checkbox" name="ecg[]" value="avb" class="accent-orange-500"> Complete/2nd degree atrioventricular block (AVB)</label>
                <label class="block items-center"><input type="checkbox" name="ecg[]" value="rbbb" class="accent-orange-500"> Complete right bundle branch block (RBBB)</label>
                <label class="block items-center"><input type="checkbox" name="ecg[]" value="lbbb" class="accent-orange-500"> Left bundle branch block (LBBB)</label>
                <label class="block items-center"><input type="checkbox" name="ecg[]" value="t-changes" class="accent-orange-500"> ST-T changes</label>
                <label class="block items-center"><input type="checkbox" name="ecg[]" value="inactive-zones" class="accent-orange-500"> Electrically inactive zones</label>
                <label class="block items-center"><input type="checkbox" name="ecg[]" value="sinus-brad" class="accent-orange-500"> Sinus bradycardia</label>
                <label class="block items-center"><input type="checkbox" name="ecg[]" value="inactive-zones" class="accent-orange-500"> 1st degree atrioventicular block (AVB)</label>
                <label class="block items-center"><input type="checkbox" name="ecg[]" value="irbb" class="accent-orange-500"> Incomplete right bundle branch block (IRBB)</label>
                <label class="block items-center"><input type="checkbox" name="ecg[]" value="lafb" class="accent-orange-500"> Upper anterior fascicular block (LAFB)</label>
                <label class="block items-center"><input type="checkbox" name="ecg[]" value="no-t-changes" class="accent-orange-500"> Non-specific ST-T changes</label>
                <label class="block items-center"><input type="checkbox" name="ecg[]" value="low-voltage" class="accent-orange-500"> Low voltage</label>
            </div>
        </div>

        <div class="form-container bg-white p-4 rounded-md shadow">
            <label for="xray" id="marker" class="block font-semibold text-orange-600 underline text-lg pb-2">X-Ray:</label>
            <select id="xray" name="xray" class="w-full p-2 border border-orange-600 rounded bg-gray-50">
                <option disabled selected value>-- select an option --</option>
                <option value="normal">Normal</option>
                <option value="cardiomegaly">Mild/Moderate Cardiomegaly</option>
            </select>
        </div>

        <div class="form-container bg-white p-4 rounded-md shadow">
            <label for="ecocardio" id="marker" class="block font-semibold text-orange-600 underline text-lg pb-2">Ecocardiography:</label>
            <select id="ecocardio" name="ecocardio" class="w-full p-2 border border-orange-600 rounded bg-gray-50">
                <option disabled selected value>-- select an option --</option>
                <option value="normal">Normal</option>
                <option value="abnormal">Abnormal</option>
            </select>
        </div>

        <div class="form-container bg-white p-4 rounded-md shadow">
            <label for="lvef" id="marker" class="block font-semibold text-orange-600 underline text-lg pb-2">LVEF (%):</label>
            <input type="number" name="lvef" class="w-full p-2 border border-orange-600 rounded bg-gray-50" placeholder="Enter LVEF% (1-100)" min="1" max="100">
        </div>

        <div class="form-container bg-white p-4 rounded-md shadow">
            <label for="mri" id="marker" class="block font-semibold text-orange-600 underline text-lg pb-2">Cardiac MRI:</label>
            <select id="mri" name="mri" class="w-full p-2 border border-orange-600 rounded bg-gray-50">
                <option disabled selected value>-- select an option --</option>
                <option value="normal">Normal</option>
                <option value="myocardial-f">Myocardial fibrosis</option>
            </select>
        </div>

        <div class="pt-3">
            <input type="hidden" id="action" name="action" value="classificationSubmit">
            <button type="submit" class="w-full bg-orange-600 text-white p-3 rounded-lg hover:bg-orange-700 transition duration-300">Send</button>
        </div>

    </form>
</div>
