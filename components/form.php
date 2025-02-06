<div class="container toggable mx-auto mt-10 p-6 bg-gray-100 rounded-lg shadow-md max-w-lg">
    <h2 class="text-black-800 text-2xl font-bold mb-4 text-center">Classification form</h2>
    <form action="index.php" method="POST" class="space-y-4">
        <div>
            <label for="symptoms" class="block font-semibold text-orange-700 pb-2">Symptoms:</label>
            <select id="symptoms" name="symptoms" required class="w-full p-2 border border-orange-400 rounded">
                <option disabled selected value>-- select an option --</option>
                <option value="asymptomatic">Asymptomatic</option>
                <option value="chf">Chronic Heart Failure symptoms (CHF)</option>
            </select>
        </div>
        <div>
            <label for="ecg" class="block font-semibold text-green-700 pb-2">ECG:</label>
            <select id="ecg" name="ecg" required class="w-full p-2 border border-orange-400 rounded">
                <option disabled selected value>-- select an option --</option>
                <option value="normal">Normal</option>
                <option value="abnormal">Abnormal</option>
            </select>
        </div>
        <div>
            <label for="xray" class="block font-semibold text-green-700 pb-2">X-Ray:</label>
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