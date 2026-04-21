<!-- RESULTS PAGE -->

<div
    class="container toggable mx-auto mt-10 mb-10 p-6 bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-900 dark:to-gray-800 rounded-2xl shadow-2xl lg:max-w-4xl border border-gray-200 dark:border-gray-700 xl:max-w-6xl">
    <h2 class="text-orange-600 text-3xl font-semibold mb-8 text-center" data-i18n="results_title">Results</h2>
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
                    echo "
                    <div class=' flex col-span-1 lg:col-span-2 bg-gradient-to-r from-red-100 to-red-200 dark:from-red-900/30 dark:to-red-800/30 border-l-4 border-red-600 dark:border-red-500 rounded-xl p-4 mb-8 mt-6 shadow-md backdrop-blur-sm p-2 mt-6'>
                        <p class='m-3 text-lg text-center'>⚠️​</p><p class='text-gray-800 dark:text-gray-200 m-4 text-sm font-medium font-semibold leading-relaxed' data-i18-n='unexpected'>Something unexpected ocurred while classifiyng data. Please try again.</p>
                    </div>
                    ";
                    exit();
                }

                // Re-evaluate and tranform algorithm results into HTML
                if ($kuschnirRes == null) {
                    $kuschnirRes = "<p class='text-red-600' data-i18n='cannot_determine'>Cannot determine which classification based on the retrieved inputs.</p>";
                } elseif ($kuschnirRes == "none") {
                    $kuschnirRes = "<p class='text-red-600' data-i18n='min_kuschnir'>The minimum criteria to classify was not met. Please, enter at least data for Symptoms and ECG OR X-Ray.</p>";
                }

                if ($brazilianRes == null) {
                    $brazilianRes = "<p class='text-red-600' data-i18n='cannot_determine'>Cannot determine which classification based on the retrieved inputs.</p>";
                } elseif ($brazilianRes == "none") {
                    $brazilianRes = "<p class='text-red-600' data-i18n='min_others'>The minimum criteria to classify was not met. Please, enter at least data for Symptoms and ECG OR X-Ray.</p>";
                }

                if ($latinAmericanRes == null) {
                    $latinAmericanRes = "<p class='text-red-600' data-i18n='cannot_determine'>Cannot determine which classification based on the retrieved inputs.</p>";
                } elseif ($latinAmericanRes == "none") {
                    $latinAmericanRes = "<p class='text-red-600' data-i18n='min_others'>The minimum criteria to classify was not met. Please, enter at least data for Symptoms and ECG OR X-Ray.</p>";
                }

                if ($sbcRes == null) {
                    $sbcRes = "<p class='text-red-600' data-i18n='cannot_determine'>Cannot determine which classification based on the retrieved inputs.</p>";
                } elseif ($sbcRes == "none") {
                    $sbcRes = "<p class='text-red-600' data-i18n='min_others'>The minimum criteria to classify was not met. Please, enter at least data for Symptoms and ECG OR X-Ray.</p>";
                }
                
                echo <<<EOT
                    <table class="w-full border-separate border-spacing-0 border-2 border-orange-600 rounded-2xl overflow-hidden shadow-lg">
                        <thead>
                            <tr class="bg-gradient-to-r from-orange-600 to-orange-700 text-white">
                            <th class="font-bold p-3 text-center uppercase tracking-wide border-b-2 border-orange-700" data-i18n="results_classification">
                                Classification
                            </th>
                            <th class="font-bold p-3 text-center uppercase tracking-wide border-b-2 border-orange-700" data-i18n="results_value">
                                Value
                            </th>
                            </tr>
                        </thead>
                        <tbody class="bg-orange-50">
                            <tr class="hover:bg-orange-100 transition border-b border-orange-300">
                                <td class="p-3 text-center font-semibold text-gray-800 border-r border-orange-300">Kuschnir</td>
                                <td class="p-3 text-center font-semibold text-orange-700">$kuschnirRes</td>
                            </tr>
                            <tr class="hover:bg-orange-100 transition border-b border-orange-300">
                                <td class="p-3 text-center font-semibold text-gray-800 border-r border-orange-300">2nd Brazilian Consensus</td>
                                <td class="p-3 text-center font-semibold text-orange-700">$brazilianRes</td>
                            </tr>
                            <tr class="hover:bg-orange-100 transition border-b border-orange-300">
                                <td class="p-3 text-center font-semibold text-gray-800 border-r border-orange-300">Latin-American Guidelines</td>
                                <td class="p-3 text-center font-semibold text-orange-700">$latinAmericanRes</td>
                            </tr>
                            <tr class="hover:bg-orange-100 transition">
                                <td class="p-3 text-center font-semibold text-gray-800 border-r border-orange-300">SBC Guidelines</td>
                                <td class="p-3 text-center font-semibold text-orange-700">$sbcRes</td>
                            </tr>
                        </tbody>
                    </table>

                    <div class=" border-2 border-blue-600 rounded-2xl shadow-lg bg-gradient-to-br from-blue-100 to-blue-200 dark:from-blue-900/20 dark:to-blue-800/20 backdrop-blur-sm">
                        <p class="bg-gradient-to-r from-blue-700 to-blue-600 text-white font-bold text-center py-3 rounded-t-2xl border-b-2 border-blue-700 uppercase tracking-wide" data-i18n="taking_into_account">
                            Taking into account:
                        </p>

                        <ul class="p-5 space-y-4">
                            <li class="border-b border-blue-300 pb-3">
                                <span class="font-semibold underline text-blue-900 dark:text-blue-200" data-i18n="symptoms_label">Symptoms:</span>
                                <p class="text-center text-gray-800 dark:text-gray-100 mt-1">$symptomsToShow</p>
                            </li>

                            <li class="border-b border-blue-300 pb-3">
                                <span class="font-semibold underline text-blue-900 dark:text-blue-200" data-i18n="ecg_label">ECG/Holter findings:</span>
                                <p class="text-center text-gray-800 dark:text-gray-100 mt-1">$ecgToShow</p>
                            </li>

                            <li class="border-b border-blue-300 pb-3">
                                <span class="font-semibold underline text-blue-900 dark:text-blue-200" data-i18n="xray_label">X-Ray:</span>
                                <p class="text-center text-gray-800 dark:text-gray-100 mt-1">$xrayToShow</p>
                            </li>

                            <li class="border-b border-blue-300 pb-3">
                                <span class="font-semibold underline text-blue-900 dark:text-blue-200" data-i18n="eco_label">Ecocardiography:</span>
                                <p class="text-center text-gray-800 dark:text-gray-100 mt-1">$ecoToShow</p>
                            </li>

                            <li class="border-b border-blue-300 pb-3">
                                <span class="font-semibold underline text-blue-900 dark:text-blue-200" data-i18n="lvef_label">LVEF:</span>
                                <p class="text-center text-gray-800 dark:text-gray-100 mt-1">$lvefToShow</p>
                            </li>

                            <li>
                                <span class="font-semibold underline text-blue-900 dark:text-blue-200" data-i18n="mri_label">Cardiac MRI:</span>
                                <p class="text-center text-gray-800 dark:text-gray-100 mt-1 mb-1">$mriToShow</p>
                            </li>
                        </ul>
                        </div>
                EOT;

                // Assumptions note
                if ($classifications["assumptions"] == true) {
                    echo <<<EOT
                    <div class=" flex col-span-1 lg:col-span-2 bg-gradient-to-r from-red-100 to-red-200 dark:from-red-900/30 dark:to-red-800/30 border-l-4 border-red-600 dark:border-red-500 rounded-xl p-4 mb-8 mt-6 shadow-md backdrop-blur-sm p-2 mt-6">
                        <p class="m-3 text-lg text-center">⚠️​</p><p class="text-gray-800 dark:text-gray-200 m-4 text-sm font-medium leading-relaxed" data-i18n="assumptions">As not enough information has been given to fully classify, assumptions has been taken. Learn more in the 'About' page.</p>
                    </div>
                    EOT;
                }

            } else {
                echo "<p class='text-center font-semibold text-red-600'>Something unexpected occurred while retrieving data. Please try again.</p>";
            }
            
        ?>

    </div>
</div>