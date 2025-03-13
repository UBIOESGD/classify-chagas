<div class="container toggable mx-auto mt-10 p-6 bg-gray-100 dark:bg-gray-800 rounded-lg shadow-md max-w-lg">
    <h2 class="text-orange-600 text-3xl font-extrabold mb-4 text-center" data-i18n="results_title">Results</h2>

    <?php
        require_once("utils/Classifier.php");

        if(!empty($params["data"])) {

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
            EOT;

        } else {
            echo "<p class='text-center font-semibold text-red-600'>Something unexpected ocurred while retrieving data. Please try again.</p>";
        }
        
    ?>

</div>