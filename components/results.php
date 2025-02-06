<div class="container toggable mx-auto mt-10 p-6 bg-gray-100 rounded-lg shadow-md max-w-lg">
    <h2 class="text-black-800 text-2xl text-center font-bold mb-5">Results</h2>

    <?php

        if(!empty($params["data"])) {

            // Calculate the result for Kuschnir classification
            $kuschnirRes = null;
            if ($params["data"]["symptoms"] == "chf") {
                $kuschnirRes = "III";
            } else if ($params["data"]["symptoms"] != "chf" && $params["data"]["ecg"] == "abnormal" && $params["data"]["xray"] == "cardiomegaly") {
                $kuschnirRes = "II";
            } else if ($params["data"]["symptoms"] != "chf" && $params["data"]["ecg"] == "abnormal" && $params["data"]["xray"] == "normal") {
                $kuschnirRes = "I";
            } else if ($params["data"]["symptoms"] != "chf" && $params["data"]["ecg"] == "normal" && $params["data"]["xray"] == "normal") {
                $kuschnirRes = "0";
            } else {
                $kuschnirRes = "<p class='text-red-600'>Cannot determine which classification based on the retrieved inputs.</p>";
            }

            echo <<<EOT
            <table class="w-full border-collapse border border-green-800 rounded-lg shadow-md">
                <thead>
                    <tr>
                        <th class="bg-orange-600 border border-orange-600 font-bold text-white p-3 text-center">Classification</th>
                        <th class="bg-orange-600 border border-orange-600 font-bold text-white p-3 text-center">Value</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="bg-orange-300 border border-orange-600 font-semibold p-3 text-center">Kuschnir</td>
                        <td class="bg-orange-300 border border-orange-600 font-semibold p-3 text-center">$kuschnirRes</td>
                    </tr>
                </tbody>
            </table>
            EOT;

        } else {
            echo "<p class='text-center font-semibold text-red-600'>Something unexpected ocurred while retrieving data. Please try again.</p>";
        }
        
    ?>

</div>