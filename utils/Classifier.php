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
            //var_dump($params);

            // Not implemented yet
            $classifications["sbc"] = "<p class='text-red-600'>Not implemented yet.</p>";

            // AUX ATTRIBUTES
            $hasCHF = isset($params["symptoms"]) && in_array("chf", $params["symptoms"]); // detects if at least one symptom is "chf"

            if ($hasCHF && isset($params["nyha"]) && !empty($params["nyha"])) { // classificates into advanced or compensated CHF for Brazilian classification 
                if ($params["nyha"] == "nyha4") {
                    $CHFtype = "advanced";
                } else {
                    $CHFtype = "compensated";
                }
            }

            $ecgFindings = isset($params["ecg"]) && !empty($params["ecg"]); // detects if there are any ECG findings

            if ($ecgFindings) { // detects if the ECG findings are suggestive of CCC for Brazilian classification
                if (!in_array("others", $params["ecg"])) {
                    $suggestiveEcg = true;
                } else {
                    $suggestiveEcg = false;
                }
            }

            // Kuschnir classification
            if ($hasCHF) {
                $classifications["kuschnir"] = "III";
            } else if (!$hasCHF && $params["xray"] == "cardiomegaly") {
                $classifications["kuschnir"] = "II";
            } else if (!$hasCHF && $ecgFindings && $params["xray"] == "normal") {
                $classifications["kuschnir"] = "I";
            } else if (!$hasCHF && !$ecgFindings && $params["xray"] == "normal") {
                $classifications["kuschnir"] = "0";
            } else {
                $classifications["kuschnir"] = "<p class='text-red-600'>Cannot determine which classification based on the retrieved inputs.</p>";
            }

            // Brazilian classification
            if ($hasCHF && $CHFtype == "advanced" && $ecgFindings && $suggestiveEcg && $params["ecocardio"] == "abnormal") {
                $classifications["brazilian"] = "D";
            } else if ($hasCHF && $CHFtype == "compensated" && $ecgFindings && $suggestiveEcg && $params["ecocardio"] == "abnormal") {
                $classifications["brazilian"] = "C";
            } else if (!$hasCHF && $ecgFindings && $suggestiveEcg && $params["ecocardio"] == "abnormal" && !empty($params["lvef"])) {
                if (intval($params["lvef"]) < 45) {
                    $classifications["brazilian"] = "B2";
                } else {
                    $classifications["brazilian"] = "B1";
                }
            } else if (!$hasCHF && $ecgFindings && $suggestiveEcg && $params["ecocardio"] == "normal") {
                $classifications["brazilian"] = "A";
            } else {
                $classifications["brazilian"] = "<p class='text-red-600'>Cannot determine which classification based on the retrieved inputs.</p>";
            }

            // Latin-American classification
            if (!$hasCHF && !$ecgFindings && $params["ecocardio"] == "normal" && $params["xray"] == "normal") {
                $classifications["latinAmerican"] = "A";
            } else if (!$hasCHF && $ecgFindings && $params["ecocardio"] == "abnormal" && $params["lvef"] >= 45) {
                $classifications["latinAmerican"] = "B1";
            } else if (!$hasCHF && $ecgFindings && $params["lvef"] < 45) {
                $classifications["latinAmerican"] = "B2";
            } else if ($hasCHF && $CHFtype == "compensated" && $ecgFindings && $params["ecocardio"] == "abnormal") {
                $classifications["latinAmerican"] = "C";
            } else if ($hasCHF && $CHFtype == "advanced" && $ecgFindings && $params["ecocardio"] == "abnormal") {
                $classifications["latinAmerican"] = "D";
            } else {
                $classifications["latinAmerican"] = "<p class='text-red-600'>Cannot determine which classification based on the retrieved inputs.</p>";
            }
            
            
            return $classifications; // return the classifications

        }

    }

?>