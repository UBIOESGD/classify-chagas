<?php
require_once("Algorithm.php");

    /**
     * Chagas classifier handler class. Retrieves the information passed by other classes,
     * converts them into auxiliar attributes and then passes them to the algorythm class.
     * Then, interprets the result and transforms it to pass them to the Results view.
     * @author UBIOESGD
     */
    class Classifier {

        /**
         * This method classifies the retrieved data and returns it in an organised way
         * for each given classification.
         * @param mixed $data as the array with all the fetched data
         * @return [] as the different classifications
         */
        public static function classify($params) {

            // Create the classifications array and establish if assumptions has been taken (default false)
            $classifications = [];
            $classifications["assumptions"] = false;
            //var_dump($params); // var dump (FOR DEBUGGING ONLY)

            // Check if the user entered values for all items (except for NYHA and MRI) in the form for assumptions display
            if (!isset($params["symptoms"]) || !isset($params["ecg"]) || !isset($params["xray"]) || !isset($params["ecocardio"]) || !isset($params["lvef"])) {
                $classifications["assumptions"] = true;
            }


            // AUX ATTRIBUTES   
            $hasNoSymptoms = isset($params["symptoms"]) && in_array("no-symptoms", $params["symptoms"]); // detects if "No symptoms" has been checked
            
            $hasNormalEcg = isset($params["ecg"]) && in_array("normal_sinus", $params["ecg"]); // detects if "Normal sinus rhythm" has been checked

            $hasCHF = isset($params["symptoms"]) && !$hasNoSymptoms && in_array("chf", $params["symptoms"]); // detects if at least one symptom is "chf" and "no-symptoms" is not checked

            if ($hasCHF && isset($params["nyha"]) && !empty($params["nyha"])) { // classificates into advanced or compensated CHF
                if ($params["nyha"] == "nyha4") {
                    $CHFtype = "advanced"; // nyha IV
                } else {
                    $CHFtype = "compensated"; // nyhas I, II and III
                }
            }

            $suggFindsKuschnir = ["sinus_brad", "heart_rate_40", "sinus_node", "sinus_arrhythmia", "sinus_tachycardia", "migratory_atrial", "af_flutter", "pacemaker", "ves", "cva", "first_degree_avb", "irbb", "lafb", "other_avb", "bbb", "st_t_changes", "t_changes", "low_voltage", "inactive_areas"]; // list of each chagas suggestive ecg find for Kuschnir
            $suggFindsBrazilian = ["heart_rate_40", "sinus_node", "sinus_arrhythmia", "sinus_tachycardia", "migratory_atrial", "af_flutter", "pacemaker", "ves", "cva", "other_avb", "bbb", "t_changes", "inactive_areas"]; // list of each chagas suggestive ecg find for 2nd Brazilian Consensus
            $suggFindsLatinAmerican = ["sinus_brad", "heart_rate_40", "sinus_node", "sinus_arrhythmia", "sinus_tachycardia", "migratory_atrial", "af_flutter", "pacemaker", "ves", "cva", "first_degree_avb", "irbb", "lafb", "other_avb", "bbb", "t_changes", "inactive_areas"]; // list of each chagas suggestive ecg find for Latin American
            $suggFindsSBC = ["heart_rate_40", "sinus_node", "af_flutter", "pacemaker", "cva", "other_avb", "bbb", "t_changes", "low_voltage", "inactive_areas"]; // list of each chagas suggestive ecg find for SBC

            $suggEcgKuschnir = isset($params["ecg"]) && !empty(array_intersect($params["ecg"], $suggFindsKuschnir)); // detects if one or more ecg finds are chagas suggestive for Kuschnir
            $suggEcgBrazilian = isset($params["ecg"]) && !empty(array_intersect($params["ecg"], $suggFindsBrazilian)); // detects if one or more ecg finds are chagas suggestive for 2nd Brazilian Consensus
            $suggEcgLatinAmerican = isset($params["ecg"]) && !empty(array_intersect($params["ecg"], $suggFindsLatinAmerican)); // detects if one or more ecg finds are chagas suggestive for Latin American
            $suggEcgSBC = isset($params["ecg"]) && !empty(array_intersect($params["ecg"], $suggFindsSBC)); // detects if one or more ecg finds are chagas suggestive for SBC

            $hasCVA = isset($params["ecg"]) && count(array_intersect(["cva"], $params["ecg"])) > 0; // detects if one or more ecg finds are Complex Ventricular Arrhythmias (for SBC)

            $hasCardiomegaly = isset($params["xray"]) && $params["xray"] == "cardiomegaly"; // detects if the user inputs Cardiomegaly

            $hasAbnormalEco = isset($params["ecocardio"]) && $params["ecocardio"] == "abnormal"; // detects if the user inputs abnormal Eco


            // CLASSIFICATIONS

            // Kuschnir classification
            if (isset($params["symptoms"]) && (isset($params["ecg"]) || isset($params["xray"]))) { // first check, if not Symptoms + ECG or X-Ray does not classify

                $classifications["kuschnir"] = Algorithm::getKuschnir($hasCHF, $suggEcgKuschnir, $hasCardiomegaly);

                if ($classifications["kuschnir"] == null) {
                    $classifications["kuschnir"] == "<p class='text-red-600' data-i18n='cannot_determine'>Cannot determine which classification based on the retrieved inputs.</p>";
                }

                /* if ($hasCHF) {
                    $classifications["kuschnir"] = "III";
                } else if ($params["xray"] == "cardiomegaly") {
                    $classifications["kuschnir"] = "II";
                } else if ($suggEcgKuschnir) {
                    $classifications["kuschnir"] = "I";
                } else if (!$hasCHF || !$suggEcgKuschnir || $params["xray"] == "normal") {
                    $classifications["kuschnir"] = "0";
                } else {
                    $classifications["kuschnir"] = "<p class='text-red-600' data-i18n='cannot_determine'>Cannot determine which classification based on the retrieved inputs.</p>";
                } */

            } else {
                $classifications["kuschnir"] = "<p class='text-red-600' data-i18n='min_kuschnir'>The minimum criteria to classify was not met. Please, enter at least data for Symptoms and ECG OR X-Ray.</p>";
            }

            
            // Brazilian classification
            if (isset($params["symptoms"]) && isset($params["ecg"])) { // first check, if not Symptoms + ECG does not classify

                $classifications["brazilian"] = Algorithm::get2ndBrazilian($hasCHF, $CHFtype, $hasAbnormalEco, $params["lvef"], $suggEcgBrazilian);

                if ($classifications["brazilian"] == null) {
                    $classifications["brazilian"] == "<p class='text-red-600' data-i18n='cannot_determine'>Cannot determine which classification based on the retrieved inputs.</p>";
                }

                /* if ($CHFtype == "advanced") {
                    $classifications["brazilian"] = "D";
                } else if ($hasCHF || $CHFtype == "compensated" || $params["ecocardio"] == "abnormal") {
                    $classifications["brazilian"] = "C";
                } else if ($params["lvef"] < 45) {
                    $classifications["brazilian"] = "B2";
                } else if ($params["lvef"] >= 45) {
                    $classifications["brazilian"] = "B1";
                } else if ($suggEcgBrazilian) {
                    $classifications["brazilian"] = "A";
                } else if (!$hasCHF || !$suggEcgBrazilian || $params["ecocardio"] == "normal") {
                    $classifications["brazilian"] = "0";
                } else {
                    $classifications["brazilian"] = "<p class='text-red-600' data-i18n='cannot_determine'>Cannot determine which classification based on the retrieved inputs.</p>";
                } */

            } else {
                $classifications["brazilian"] = "<p class='text-red-600' data-i18n='min_others'>The minimum criteria to classify was not met. Please, enter at least data for Symptoms and ECG.</p>";
            }

            
            // Latin-American classification
            if (isset($params["symptoms"]) && isset($params["ecg"])) { // first check, if not Symptoms + ECG does not classify

                $classifications["latinAmerican"] = Algorithm::getLatinAmerican($hasCHF, $CHFtype, $hasAbnormalEco, $params["lvef"], $suggEcgLatinAmerican);

                if ($classifications["latinAmerican"] == null) {
                    $classifications["latinAmerican"] == "<p class='text-red-600' data-i18n='cannot_determine'>Cannot determine which classification based on the retrieved inputs.</p>";
                }    

                /* if ($CHFtype == "advanced") {
                    $classifications["latinAmerican"] = "D";
                } else if ($hasCHF || $CHFtype == "compensated") {
                    $classifications["latinAmerican"] = "C";
                } else if ($params["lvef"] < 45) {
                    $classifications["latinAmerican"] = "B2";
                } else if ($suggEcgLatinAmerican || ($params["ecocardio"] == "abnormal" && $params["lvef"] >= 45)) {
                    $classifications["latinAmerican"] = "B1";
                } else if (!$hasCHF || !$suggEcgLatinAmerican || $params["ecocardio"] == "normal") {
                    $classifications["latinAmerican"] = "A";
                } else {
                    $classifications["latinAmerican"] = "<p class='text-red-600' data-i18n='cannot_determine'>Cannot determine which classification based on the retrieved inputs.</p>";
                } */

            } else {
                $classifications["latinAmerican"] = "<p class='text-red-600' data-i18n='min_others'>The minimum criteria to classify was not met. Please, enter at least data for Symptoms and ECG.</p>";
            }


            // SBC classification
            if (isset($params["symptoms"]) && isset($params["ecg"])) { // first check, if not Symptoms + ECG does not classify

                $classifications["sbc"] = Algorithm::getSBC($hasCHF, $CHFtype, $hasCardiomegaly, $params["lvef"], $hasCVA, $hasAbnormalEco, $suggEcgSBC);

                if ($classifications["sbc"] == null) {
                    $classifications["sbc"] == "<p class='text-red-600' data-i18n='cannot_determine'>Cannot determine which classification based on the retrieved inputs.</p>";
                }

                /* if (($params["lvef"] >= 0 && $params["lvef"] <= 25) || $params["xray"] == "cardiomegaly") {
                    $classifications["sbc"] = "D";
                } else if (($hasCHF || $params["nyha"] == "nyha2" || $params["nyha"] == "nyha3" || $params["nyha"] == "nyha4") || $hasCVA || ($params["lvef"] >= 26 && $params["lvef"] <= 40)) {
                    $classifications["sbc"] = "C";
                } else if ($params["lvef"] >= 41 && $params["lvef"] <= 54) {
                    $classifications["sbc"] = "B2";
                } else if ($params["nyha"] == "nyha1" || $suggEcgSBC) {
                    $classifications["sbc"] = "B1";
                } else if (!$suggEcgSBC || $params["ecocardio"] == "normal" || $params["lvef"] >= 55) {
                    $classifications["sbc"] = "A";
                } else {
                    $classifications["sbc"] = "<p class='text-red-600' data-i18n='cannot_determine'>Cannot determine which classification based on the retrieved inputs.</p>";
                } */

            } else {
                $classifications["sbc"] = "<p class='text-red-600' data-i18n='min_others'>The minimum criteria to classify was not met. Please, enter at least data for Symptoms and ECG.</p>";
            }
            


            return $classifications; // return the classifications

        }

    }

?>