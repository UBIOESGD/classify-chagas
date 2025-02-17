<?php

    /**
     * Chagas classifier algoryhtm class.
     * @author UBIOESGD
     */
    class Classifier {

        /**
         * This method classifies the retrieved data and returns it in an organised way
         * for each given classification
         * @param mixed $data as the array with all the fetched data
         * @return [] as the different classifications
         */
        public static function classify($params) {

            // Create the classifications array
            $classifications = [];
            // var_dump($params);

            // Not implemented yet
            $classifications["brazilian"] = "<p class='text-red-600'>Cannot determine which classification based on the retrieved inputs.</p>";
            $classifications["latinAmerican"] = "<p class='text-red-600'>Cannot determine which classification based on the retrieved inputs.</p>";
            $classifications["sbc"] = "<p class='text-red-600'>Cannot determine which classification based on the retrieved inputs.</p>";

            // Aux attributes
            $hasCHF = isset($params["symptoms"]) && in_array("chf", $params["symptoms"]); // detects if at least one symptom is "chf"

            // Kuschnir classification
            if ($hasCHF) {
                $classifications["kuschnir"] = "III";
            } else if (!$hasCHF && $params["xray"] == "cardiomegaly") {
                $classifications["kuschnir"] = "II";
            } else if (!$hasCHF && $params["ecg"] == "abnormal" && $params["xray"] == "normal") {
                $classifications["kuschnir"] = "I";
            } else if (!$hasCHF && $params["ecg"] == "normal" && $params["xray"] == "normal") {
                $classifications["kuschnir"] = "0";
            } else {
                $classifications["kuschnir"] = "<p class='text-red-600'>Cannot determine which classification based on the retrieved inputs.</p>";
            }

            return $classifications; // return

        }

    }

?>