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
            $hasNoSymptoms = isset($params["symptoms"]) && in_array("no-symptoms", $params["symptoms"]);
            $hasNormalEcg = isset($params["ecg"]) && in_array("normal", $params["ecg"]);

            $hasCHF = isset($params["symptoms"]) && !$hasNoSymptoms && in_array("chf", $params["symptoms"]); // detects if at least one symptom is "chf" and "no-symptoms" is not checked

            if ($hasCHF && isset($params["nyha"]) && !empty($params["nyha"])) { // classificates into advanced or compensated CHF for Brazilian classification 
                if ($params["nyha"] == "nyha4") {
                    $CHFtype = "advanced";
                } else {
                    $CHFtype = "compensated";
                }
            }

            // Detect if there are any ECG findings and "normal" is not checked
            $ecgFindings = isset($params["ecg"]) && !empty($params["ecg"]) && !$hasNormalEcg;

            // Define which ECG findings are not suggestive for CCC
            $nonSuggestiveEcgFindings = ["sinus-brad", "inactive-zones", "irbb", "lafb", "no-t-changes", "low-voltage"];

            if ($ecgFindings) {
                // Check if any of the ECG findings are suggestive (not in the non-suggestive list)
                $suggestiveEcg = false;
                foreach ($params["ecg"] as $finding) {
                    if (!in_array($finding, $nonSuggestiveEcgFindings)) {
                        $suggestiveEcg = true;
                        break;
                    }
                }
            } else {
                $suggestiveEcg = false;
            }

            // Kuschnir classification
            if ($hasCHF) {
                $classifications["kuschnir"] = "III";
            } else if (!$hasCHF && $params["xray"] == "cardiomegaly") {
                $classifications["kuschnir"] = "II";
            } else if (!$hasCHF && $ecgFindings && $params["xray"] == "normal") {
                $classifications["kuschnir"] = "I";
            } else if (!$hasCHF && (!$ecgFindings || $hasNormalEcg) && $params["xray"] == "normal") {
                $classifications["kuschnir"] = "0";
            } else {
                $classifications["kuschnir"] = "<p class='text-red-600'>Cannot determine which classification based on the retrieved inputs.</p>";
            }

            // Brazilian classification
            if ($hasCHF && isset($CHFtype) && $CHFtype == "advanced" && $ecgFindings && $suggestiveEcg && $params["ecocardio"] == "abnormal") {
                $classifications["brazilian"] = "D";
            } else if ($hasCHF && isset($CHFtype) && $CHFtype == "compensated" && $ecgFindings && $suggestiveEcg && $params["ecocardio"] == "abnormal") {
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
            if (($hasNoSymptoms || !$hasCHF) && ($hasNormalEcg || !$ecgFindings) && $params["ecocardio"] == "normal" && $params["xray"] == "normal") {
                $classifications["latinAmerican"] = "A";
            } else if (!$hasCHF && $ecgFindings && $params["ecocardio"] == "abnormal" && isset($params["lvef"]) && $params["lvef"] >= 45) {
                $classifications["latinAmerican"] = "B1";
            } else if (!$hasCHF && $ecgFindings && isset($params["lvef"]) && $params["lvef"] < 45) {
                $classifications["latinAmerican"] = "B2";
            } else if ($hasCHF && isset($CHFtype) && $CHFtype == "compensated" && $ecgFindings && $params["ecocardio"] == "abnormal") {
                $classifications["latinAmerican"] = "C";
            } else if ($hasCHF && isset($CHFtype) && $CHFtype == "advanced" && $ecgFindings && $params["ecocardio"] == "abnormal") {
                $classifications["latinAmerican"] = "D";
            } else {
                $classifications["latinAmerican"] = "<p class='text-red-600'>Cannot determine which classification based on the retrieved inputs.</p>";
            }
            
            
            return $classifications; // return the classifications

        }

    }

?>