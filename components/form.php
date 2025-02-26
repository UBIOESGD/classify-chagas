<div class="container toggable mx-auto mt-10 p-6 bg-gray-100 rounded-lg shadow-md max-w-lg">
    <h2 class="text-black-800 text-2xl font-bold mb-4 text-center">Classification form</h2>
    <div>
        <p class="text-black-800 mt-6 mb-6 font-bold">* <i>If any of the next inputs were not performed/does not exist data for them, leave them blank.</i></p>
    </div>
    <form action="index.php" method="POST" class="space-y-4">
        <div id="symptoms">
            <label id="marker" class="block font-semibold text-black-800 pb-2">Symptoms:</label>    
            <div class="grid grid-cols-3 gap-2">
                <label><input type="checkbox" name="symptoms[]" value="no-chf"> Dizziness</label>
                <label><input type="checkbox" name="symptoms[]" value="no-chf"> Syncope</label>
                <label><input type="checkbox" name="symptoms[]" value="no-chf"> Palpitations</label>
                <label><input type="checkbox" name="symptoms[]" value="chf"> Peripheral Edema (CHF)</label>
                <label><input type="checkbox" name="symptoms[]" value="chf"> Wheezings (CHF)</label>
                <label><input type="checkbox" name="symptoms[]" value="chf"> Fatigue (CHF)</label>
                <label><input type="checkbox" name="symptoms[]" value="chf"> Abdominal Distention (CHF)</label>
                <label><input type="checkbox" name="symptoms[]" value="chf"> Weight Gain (CHF)</label>
                <label><input type="checkbox" name="symptoms[]" value="chf"> Dyspnea (CHF)</label>
                <label><input type="checkbox" name="symptoms[]" value="no-chf"> Chest Pain</label>
            </div>
        </div>
        <div>
            <label id="marker" class="block font-semibold text-black-800 pb-2">ECG Findings:</label>
            <div class="grid grid-cols-1 gap-2">
                <label><input type="checkbox" name="ecg[]" value="sinus-brady"> Heart rate < 40 bpm</label>
                <label><input type="checkbox" name="ecg[]" value="sinus-node"> Sinus node dysfunction</label>
                <label><input type="checkbox" name="ecg[]" value="af"> Atrial fibrillation</label>
                <label><input type="checkbox" name="ecg[]" value="ves"> Polymorphic/repetitive ventricular extrasystoles</label>
                <label><input type="checkbox" name="ecg[]" value="nsvt"> Non-sustained ventricular tachycardia (NSVT)</label>
                <label><input type="checkbox" name="ecg[]" value="avb"> Complete/2nd degree atrioventricular block (AVB)</label>
                <label><input type="checkbox" name="ecg[]" value="rbbb"> Complete right bundle branch block (RBBB)</label>
                <label><input type="checkbox" name="ecg[]" value="lbbb"> Left bundle branch block (LBBB)</label>
                <label><input type="checkbox" name="ecg[]" value="t-changes"> ST-T changes</label>
                <label><input type="checkbox" name="ecg[]" value="inactive-zones"> Electrically inactive zones</label>
                <label><input type="checkbox" name="ecg[]" value="others"> Others</label>
            </div>
        </div>
        <div>
            <label for="xray" id="marker" class="block font-semibold text-black-800 pb-2">X-Ray:</label>
            <select id="xray" name="xray" class="w-full p-2 border border-orange-400 rounded">
                <option disabled selected value>-- select an option --</option>
                <option value="normal">Normal</option>
                <option value="cardiomegaly">Mild/Moderate cardiomegaly</option>
            </select>
        </div>
        <div>
            <label for="ecocardio" id="marker" class="block font-semibold text-black-800 pb-2">Ecocardiography:</label>
            <select id="ecocardio" name="ecocardio" class="w-full p-2 border border-orange-400 rounded">
                <option disabled selected value>-- select an option --</option>
                <option value="normal">Normal</option>
                <option value="abnormal">Abnormal</option>
            </select>
        </div>
        <div>
            <label for="lvef" id="marker" class="block font-semibold text-black-800 pb-2">LVEF (%)</label>
            <input type="number" name="lvef" class="w-full p-2 border border-orange-400 rounded bg-gray-200" placeholder="Enter LVEF% (1-100)" min="1" max="100" />
        </div>
        <div class="pt-3">
            <input type="hidden" id="action" name="action" value="classificationSubmit" />
            <button type="submit" class="w-full bg-orange-600 text-white p-2 rounded hover:bg-orange-700">Send</button>
        </div>
    </form>
</div>