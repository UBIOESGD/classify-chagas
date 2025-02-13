<div class="container toggable mx-auto mt-10 p-6 bg-gray-100 rounded-lg shadow-md max-w-lg">
    <h2 class="text-black-800 text-2xl font-bold mb-4 text-center">Classification form</h2>
    <form action="index.php" method="POST" class="space-y-4">
        <div>
            <label id="marker" class="block font-semibold text-black-800 pb-2">Symptoms:</label>    
            <div class="grid grid-cols-2 gap-2">
                <label><input type="checkbox" name="symptoms[]" value="dizziness"> Dizziness</label>
                <label><input type="checkbox" name="symptoms[]" value="syncope"> Syncope</label>
                <label><input type="checkbox" name="symptoms[]" value="palpitations"> Palpitations</label>
                <label><input type="checkbox" name="symptoms[]" value="edema"> Peripheral Edema (CHF)</label>
                <label><input type="checkbox" name="symptoms[]" value="wheezings"> Wheezings (CHF)</label>
                <label><input type="checkbox" name="symptoms[]" value="fatigue"> Fatigue (CHF)</label>
                <label><input type="checkbox" name="symptoms[]" value="distention"> Abdominal Distention (CHF)</label>
                <label><input type="checkbox" name="symptoms[]" value="weightgain"> Weight Gain (CHF)</label>
                <label><input type="checkbox" name="symptoms[]" value="dyspnea"> Dyspnea (CHF)</label>
                <label><input type="checkbox" name="symptoms[]" value="chestpain"> Chest Pain</label>
            </div>
        </div>
        <div>
            <label for="ecg" id="marker" class="block font-semibold text-black-800 pb-2">ECG:</label>
            <select id="ecg" name="ecg" required class="w-full p-2 border border-orange-400 rounded">
                <option disabled selected value>-- select an option --</option>
                <option value="normal">Normal</option>
                <option value="abnormal">Abnormal</option>
            </select>
        </div>
        <div>
            <label for="xray" id="marker" class="block font-semibold text-black-800 pb-2">X-Ray:</label>
            <select id="xray" name="xray" required class="w-full p-2 border border-orange-400 rounded">
                <option disabled selected value>-- select an option --</option>
                <option value="normal">Normal</option>
                <option value="cardiomegaly">Mild/Moderate cardiomegaly</option>
            </select>
        </div>
        <div class="pt-3">
            <input type="hidden" id="action" name="action" value="classificationSubmit" />
            <button type="submit" class="w-full bg-orange-600 text-white p-2 rounded hover:bg-orange-700">Send</button>
        </div>
    </form>
</div>