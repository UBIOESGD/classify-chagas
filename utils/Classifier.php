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

            // Create the classifications array and establish if assumptions has been taken (default false)
            $classifications = [];
            $classifications["assumptions"] = false;
            //var_dump($params);

            // AUX ATTRIBUTES
            $hasNoSymptoms = isset($params["symptoms"]) && in_array("no-symptoms", $params["symptoms"]);
            
            $hasNormalEcg = isset($params["ecg"]) && in_array("normal_sinus", $params["ecg"]);

            $hasCHF = isset($params["symptoms"]) && !$hasNoSymptoms && in_array("chf", $params["symptoms"]); // detects if at least one symptom is "chf" and "no-symptoms" is not checked

            if ($hasCHF && isset($params["nyha"]) && !empty($params["nyha"])) { // classificates into advanced or compensated CHF for Brazilian and SBC classifications 
                if ($params["nyha"] == "nyha4") {
                    $CHFtype = "advanced";
                } else {
                    $CHFtype = "compensated";
                }
            }

            //$hasCVAs = count(array_intersect(["svt", "poly_ves", "nsvt"], $params["ecg"])) > 0; // if one of the three values is in ecg findings, it will have CVAs

            //$nonSuggestiveEcgFindings = ["sinus-brad", "inactive-zones", "irbb", "lafb", "no-t-changes", "low-voltage", "complex-arr", "svt"]; // check if any of the ECG findings are suggestive (not in the non-suggestive list)
            //if ($ecgFindings) {
                //$suggestiveEcg = false; 
                //foreach ($params["ecg"] as $finding) { 
                    //if (!in_array($finding, $nonSuggestiveEcgFindings)) {
                        //$suggestiveEcg = true;
                        //break;
                    //}
                //}
            //} else {
                //$suggestiveEcg = false;
            //}

            $suggFindsKuschnir = ["sinus_brad", "heart_rate_40", "sinus_node", "sinus_arrhythmia", "sinus_tachycardia", "migratory_atrial", "af_flutter", "pacemaker", "ves", "cva", "first_degree_avb", "irbb", "lafb", "other_avb", "bbb", "st_t_changes", "t_changes", "low_voltage", "inactive_areas"];
            $suggFindsBrazilian = ["heart_rate_40", "sinus_node", "sinus_arrhythmia", "sinus_tachycardia", "migratory_atrial", "af_flutter", "pacemaker", "ves", "cva", "other_avb", "bbb", "t_changes", "inactive_areas"];
            $suggFindsLatinAmerican = ["sinus_brad", "heart_rate_40", "sinus_node", "sinus_arrhythmia", "sinus_tachycardia", "migratory_atrial", "af_flutter", "pacemaker", "ves", "cva", "first_degree_avb", "irbb", "lafb", "other_avb", "bbb", "t_changes", "inactive_areas"];
            $suggFindsSBC = ["heart_rate_40", "sinus_node", "af_flutter", "pacemaker", "cva", "other_avb", "bbb", "t_changes", "low_voltage", "inactive_areas"];

            $suggEcgKuschnir = !empty(array_intersect($params["ecg"], $suggFindsKuschnir));
            $suggEcgBrazilian = !empty(array_intersect($params["ecg"], $suggFindsBrazilian));
            $suggEcgLatinAmerican = !empty(array_intersect($params["ecg"], $suggFindsLatinAmerican));
            $suggEcgSBC = !empty(array_intersect($params["ecg"], $suggFindsSBC));

            $hasCVA = count(array_intersect(["cva"], $params["ecg"])) > 0;

            // CLASSIFICATIONS

            // Kuschnir classification
            if (isset($params["symptoms"]) && (isset($params["ecg"]) || isset($params["xray"]))) { // first check, if not Symptoms + ECG or X-Ray does not classify
                
                // OLD
                /* if ($hasCHF) {
                    $classifications["kuschnir"] = "III";
                } else if (!$hasCHF && ($params["xray"] == "cardiomegaly" || $ecgFindings)) {
                    $classifications["kuschnir"] = "II";
                } else if (!$hasCHF && $ecgFindings && $params["xray"] == "normal") {
                    $classifications["kuschnir"] = "I";
                } else if (!$hasCHF && (!$ecgFindings || $hasNormalEcg)) {
                    $classifications["kuschnir"] = "0";
                    $classifications["assumptions"] = true; // ASSUMPTION: if we don't detect a value in xray we will assume its normality to classify as a 0
                    if ($params["xray"] == "normal") { 
                        $classifications["assumptions"] = false;
                    }
                } else {
                    $classifications["kuschnir"] = "<p class='text-red-600' data-i18n='cannot_determine'>Cannot determine which classification based on the retrieved inputs.</p>";
                } */

                if ($hasCHF) {
                    $classifications["kuschnir"] = "III";
                } else if ($params["xray"] == "cardiomegaly") {
                    $classifications["kuschnir"] = "II";
                } else if ($suggEcgKuschnir) {
                    $classifications["kuschnir"] = "I";
                } else if (!$suggEcgKuschnir) {
                    $classifications["kuschnir"] = "0";
                } else {
                    $classifications["kuschnir"] = "<p class='text-red-600' data-i18n='cannot_determine'>Cannot determine which classification based on the retrieved inputs.</p>";
                }

            } else {
                $classifications["kuschnir"] = "<p class='text-red-600' data-i18n='min_kuschnir'>The minimum criteria to classify was not met. Please, enter at least data for Symptoms and ECG OR X-Ray.</p>";
            }

            
            // Brazilian classification
            if (isset($params["symptoms"]) && isset($params["ecg"])) { // first check, if not Symptoms + ECG does not classify

                /* if ($hasCHF && !$ecgFindings && $params["xray"] == "normal" && $params["ecocardio"] == "normal" && $params["lvef"] > 55) { // SPECIFIC CASE: All inputs normal but CHF will be considered as a 0 still
                    $classifications["brazilian"] = "0";
                    $classifications["assumptions"] = true;
                } else if ($hasCHF && isset($CHFtype) && $CHFtype == "advanced" && $ecgFindings && $suggestiveEcg) {
                    $classifications["brazilian"] = "D";
                } else if ($hasCHF && isset($CHFtype) && $CHFtype == "compensated" && $ecgFindings) {
                    $classifications["brazilian"] = "C";
                    if ($suggestiveEcg) {
                        $classifications["brazilian"] = "C";
                    } else {
                        $classifications["assumptions"] = true; // ASSUMPTION: If we don't get suggestive ECG values we will still consider this as a C
                    }
                } else if (!$hasCHF && $ecgFindings && $suggestiveEcg && $params["ecocardio"] == "abnormal" && !empty($params["lvef"])) {
                    if (intval($params["lvef"]) < 45) {
                        $classifications["brazilian"] = "B2";
                    } else {
                        $classifications["brazilian"] = "B1";
                    }
                } else if (!$hasCHF && $ecgFindings && $suggestiveEcg && $params["ecocardio"] == "normal") {
                    $classifications["brazilian"] = "A";
                } else if (!$hasCHF && $hasNormalEcg && $params["ecocardio"] == "normal") {
                    $classifications["brazilian"] = "0";
                } else {
                    $classifications["brazilian"] = "<p class='text-red-600' data-i18n='cannot_determine'>Cannot determine which classification based on the retrieved inputs.</p>";
                } */

                if ($CHFtype == "advanced") {
                    $classifications["brazilian"] = "D";
                } else if (($hasCHF || $CHFtype == "compensated") || ($params["ecocardio"] == "abnormal")) {
                    $classifications["brazilian"] = "C";
                } else if ($params["lvef"] < 45) {
                    $classifications["brazilian"] = "B2";
                } else if ($params["lvef"] >= 45) {
                    $classifications["brazilian"] = "B1";
                } else if ($params["ecocardio"] == "normal") {
                    $classifications["brazilian"] = "A";
                } else if (!$suggEcgBrazilian) {
                    $classifications["brazilian"] = "0";
                }

            } else {
                $classifications["brazilian"] = "<p class='text-red-600' data-i18n='min_others'>The minimum criteria to classify was not met. Please, enter at least data for Symptoms and ECG.</p>";
            }

            
            // Latin-American classification
            if (isset($params["symptoms"]) && isset($params["ecg"])) { // first check, if not Symptoms + ECG does not classify

                /* if ($hasCHF && !$ecgFindings && $params["xray"] == "normal" && $params["ecocardio"] == "normal" && $params["lvef"] > 55 && $params["mri"] == "normal") { // SPECIFIC CASE: All inputs normal but CHF will be considered as an A still
                    $classifications["latinAmerican"] = "A";
                    $classifications["assumptions"] = true;
                } else if ($hasCHF && isset($CHFtype) && $CHFtype == "advanced" && $ecgFindings && $params["ecocardio"] == "abnormal") {
                    $classifications["latinAmerican"] = "D";
                } else if ($hasCHF && isset($CHFtype) && $CHFtype == "compensated") {
                    $classifications["latinAmerican"] = "C";
                    if ($ecgFindings && $params["ecocardio"] == "abnormal") {
                        $classifications["latinAmerican"] = "C";
                    } else {
                        $classifications["assumptions"] = true; // ASSUMPTION: if we don't get values for ECG and ecocardio we still will assume it's a C
                    }
                } else if (!$hasCHF && $ecgFindings && isset($params["lvef"]) && $params["lvef"] < 45) {
                    $classifications["latinAmerican"] = "B2";
                } else if (!$hasCHF && $ecgFindings && $params["ecocardio"] == "abnormal" && isset($params["lvef"]) && $params["lvef"] >= 45) {
                    $classifications["latinAmerican"] = "B1";
                } else if (($hasNoSymptoms || !$hasCHF) && ($hasNormalEcg || !$ecgFindings) && $params["ecocardio"] == "normal") {
                    $classifications["latinAmerican"] = "A";
                } else {
                    $classifications["latinAmerican"] = "<p class='text-red-600' data-i18n='cannot_determine'>Cannot determine which classification based on the retrieved inputs.</p>";
                } */

                if ($CHFtype == "advanced") {
                    $classifications["latinAmerican"] = "D";
                } else if ($hasCHF || $CHFtype == "compensated") {
                    $classifications["latinAmerican"] = "C";
                } else if ($params["lvef"] < 45) {
                    $classifications["latinAmerican"] = "B2";
                } else if ($params["ecocardio"] == "abnormal" || $params["lvef"] >= 45) {
                    $classifications["latinAmerican"] = "B1";
                } else if (!$hasCHF || !$suggEcgLatinAmerican || $params["ecocardio"] == "normal") {
                    $classifications["latinAmerican"] = "A";
                }

            } else {
                $classifications["latinAmerican"] = "<p class='text-red-600' data-i18n='min_others'>The minimum criteria to classify was not met. Please, enter at least data for Symptoms and ECG.</p>";
            }


            // SBC classification!
            if (isset($params["symptoms"]) && isset($params["ecg"])) { // first check, if not Symptoms + ECG does not classify


                if (($params["lvef"] >= 0 && $params["lvef"] <= 25) || $params["xray"] == "cardiomegaly") {
                    $classifications["sbc"] = "D";
                } else if (($params["nyha"] == "nyha2" || $params["nyha"] == "nyha3" || $params["nyha"] == "nyha4") || $hasCVA || ($params["lvef"] >= 26 && $params["lvef"] <= 40)) {
                    $classifications["sbc"] = "C";
                } else if ($params["lvef"] >= 41 && $params["lvef"] <= 54) {
                    $classifications["sbc"] = "B2";
                } else if ($params["nyha"] == "nyha1" || $suggEcgSBC) {
                    $classifications["sbc"] = "B1";
                } else if ($hasNormalEcg || $params["xray"] == "normal" || $params["lvef"] >= 55) {
                    $classifications["sbc"] = "A";
                } else {
                    $classifications["sbc"] = "<p class='text-red-600' data-i18n='cannot_determine'>Cannot determine which classification based on the retrieved inputs.</p>";
                }


                //**
                //  OLD ALGORYTHM
                // */ 

                // if ($hasNormalEcg && !$ecgFindings && $params["xray"] == "normal" && $params["lvef"] < 55) { // SPECIFIC CASE: Normal Symptoms + Normal ECG + Normal X-Ray + Normal Ecocardio + FEVI < 55 + Normal MRI = B2
                //     $classifications["sbc"] = "B2";
                //     $classifications["assumptions"] = true;
                // } else if ($hasCHF && $CHFtype == "advanced" && $hasSVT && $params["lvef"] <= 25 && $params["mri"] == "myocardial-f" && $params["xray"] == "cardiomegaly") {
                //     $classifications["sbc"] = "D";
                // } else if ($hasCHF && isset($params["nyha"]) && $hasSVT && $params["lvef"] < 55 && $params["lvef"] > 25 && $params["mri"] == "myocardial-f" && $params["xray"] == "cardiomegaly") {
                //     $classifications["sbc"] = "C";
                // } else if ($hasCHF && $params["nyha"] == "nyha1" && $ecgFindings && !empty($params["lvef"])) {
                //     if ($params["xray"] == "normal") {
                //         if ($params["lvef"] < 55) {
                //             $classifications["sbc"] = "B2";
                //         } else {
                //             $classifications["sbc"] = "B1";
                //         }
                //     } else if (empty($params["xray"])) {
                //         if ($params["lvef"] < 55) {
                //             $classifications["sbc"] = "B2";
                //             $classifications["assumptions"] = true; // ASSUMPTION: If we don't have xray value, we will still assume it's B2
                //         } else {
                //             $classifications["sbc"] = "B1";
                //             $classifications["assumptions"] = true; // ASSUMPTION: If we don't have xray value, we will still assume it's B1
                //         }
                //     }  
                // } else if ($hasNormalEcg && !$ecgFindings && $params["xray"] == "normal") {
                //     $classifications["sbc"] = "A";
                // } else {
                //     $classifications["sbc"] = "<p class='text-red-600' data-i18n='cannot_determine'>Cannot determine which classification based on the retrieved inputs.</p>";
                // }

            } else {
                $classifications["sbc"] = "<p class='text-red-600' data-i18n='min_others'>The minimum criteria to classify was not met. Please, enter at least data for Symptoms and ECG.</p>";
            }
            
            
            return $classifications; // return the classifications

        }

    }

?>