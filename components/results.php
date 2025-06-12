<div class="container toggable mx-auto mt-10 mb-10 p-6 bg-gray-100 dark:bg-gray-800 rounded-lg shadow-md max-w-5xl">
    <h2 class="text-orange-600 text-3xl font-extrabold mb-8 text-center" data-i18n="results_title">Results</h2>
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <?php
            require_once("utils/Classifier.php");

            if(!empty($params["data"])) {

                // Save the individual selected params
                $symptomsToShow = "<span data-result='no-data'>No data</span>";
                if (!empty($params["data"]["symptoms"])) { // show only 1 no-chf or chf (the last one with priority)
                    $symptoms = array_unique($params["data"]["symptoms"]);
                    if (in_array("chf", $symptoms) && in_array("no-chf", $symptoms)) {
                        $symptoms = array_diff($symptoms, ["no-chf"]);
                    }
                    $symptomsToShow = "<span data-result='symptoms'>" . implode(", ", $symptoms) . "</span>";
                }

                $ecgToShow = "<span data-result='no-data'>No data</span>";
                if (!empty($params["data"]["ecg"])) {
                    $ecgToShow = "<span data-result='ecg'>" . implode(", ", $params["data"]["ecg"]) . "</span>";
                }

                $xrayToShow = "<span data-result='no-data'>No data</span>";
                if (!empty($params["data"]["xray"])) {
                    $xrayToShow = "<span data-result='xray'>" . $params["data"]["xray"] . "</span>";
                }

                $ecoToShow = "<span data-result='no-data'>No data</span>";
                if (!empty($params["data"]["ecocardio"])) {
                    $ecoToShow = "<span data-result='ecocardio'>" . $params["data"]["ecocardio"] . "</span>";
                }

                $lvefToShow = "<span data-result='no-data'>No data</span>";
                if (!empty($params["data"]["lvef"])) {
                    $lvefToShow = $params["data"]["lvef"] . " %";
                }

                $mriToShow = "<span data-result='no-data'>No data</span>";
                if (!empty($params["data"]["mri"])) {
                    $mriToShow = "<span data-result='mri'>" . $params["data"]["mri"] . "</span>";
                }

                // Calculate the result for the different classifications
                $classifications = Classifier::classify($params["data"]);
                if(!empty($classifications)) {
                    $kuschnirRes = $classifications["kuschnir"];
                    $brazilianRes = $classifications["brazilian"];
                    $latinAmericanRes = $classifications["latinAmerican"];
                    $sbcRes = $classifications["sbc"];
                } else {
                    echo "<p class='text-center font-semibold text-red-600' data-i18-n='unexpected'>Something unexpected ocurred while classifiyng data. Please try again.</p>";
                    exit();
                }
                
                echo <<<EOT
                    <table class="w-full border-collapse border border-green-800 rounded-lg shadow-md">
                        <thead>
                            <tr>
                                <th class="bg-orange-600 border border-orange-600 font-bold text-white p-3 text-center" data-i18n="results_classification">Classification</th>
                                <th class="bg-orange-600 border border-orange-600 font-bold text-white p-3 text-center" data-i18n="results_value">Value</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="bg-orange-300 border border-orange-600 font-semibold p-3 text-center">Kuschnir</td>
                                <td class="bg-orange-300 border border-orange-600 font-semibold p-3 text-center">$kuschnirRes</td>
                            </tr>
                            <tr>
                                <td class="bg-orange-300 border border-orange-600 font-semibold p-3 text-center">2nd Brazilian Consensus</td>
                                <td class="bg-orange-300 border border-orange-600 font-semibold p-3 text-center">$brazilianRes</td>
                            </tr>
                            <tr>
                                <td class="bg-orange-300 border border-orange-600 font-semibold p-3 text-center">Latin-American Guidelines</td>
                                <td class="bg-orange-300 border border-orange-600 font-semibold p-3 text-center">$latinAmericanRes</td>
                            </tr>
                            <tr>
                                <td class="bg-orange-300 border border-orange-600 font-semibold p-3 text-center">SBC Guidelines</td>
                                <td class="bg-orange-300 border border-orange-600 font-semibold p-3 text-center">$sbcRes</td>
                            </tr>
                        </tbody>
                    </table>

                    <div class="bg-blue-300 border border-blue-600">
                        <p class="bg-blue-600 p-3 font-semibold text-white text-center border border-blue-600" data-i18n="taking_in_account">Taking in account:</p>
                        <li class="font-semibold p-3 ml-8 underline" data-i18n="symptoms_label">Symptoms:</li>
                        <p class="text-center">$symptomsToShow</p>
                        <li class="font-semibold p-3 ml-8 underline" data-i18n="ecg_label">ECG/Holter findings:</li>
                        <p class="text-center p-2">$ecgToShow</p>
                        <li class="font-semibold p-3 ml-8 underline" data-i18n="xray_label">X-Ray:</li>
                        <p class="text-center">$xrayToShow</p>
                        <li class="font-semibold p-3 ml-8 underline" data-i18n="eco_label">Ecocardiography:</li>
                        <p class="text-center">$ecoToShow</p>
                        <li class="font-semibold p-3 ml-8 underline" data-i18n="lvef_label">LVEF:</li>
                        <p class="text-center">$lvefToShow</p>
                        <li class="font-semibold p-3 ml-8 underline" data-i18n="mri_label">Cardiac MRI:</li>
                        <p class="text-center mb-6">$mriToShow</p>
                    </div>
                EOT;

                // Assumptions note
                if ($classifications["assumptions"] == true) {
                    echo <<<EOT
                    <div class="col-span-1 lg:col-span-2 bg-red-300 border-l-8 border-red-600 rounded-md p-2 mt-6">
                        <p class="text-grey-900 m-4 text-sm font-semibold" data-i18n="assumptions">As not enough information has been given to fully classify, assumptions has been taken. Learn more in the 'About' page.</p>
                    </div>
                    EOT;
                }

            } else {
                echo "<p class='text-center font-semibold text-red-600'>Something unexpected occurred while retrieving data. Please try again.</p>";
            }
            
        ?>

    </div>
</div>