<?php

/**
 * Chagas classification algorithm class.
 * Contains methods for different classification systems commonly used in the classifying of Chagas patients.
 * IMPORTANT NOTE: All methods are designed to have, at minimum, CHF symptoms and ECG as mandatory attributes, while the others can be set to `null`.
 * It is recommended to use the standard classes for each attribute. For example, if the patient did not undergo a chest X-ray,
 * the `$hasCardiomegaly` attribute should be set to `null`.
 * @author UBIOESGD
 */
class Algorithm
{

    /**
     * Kuschnir classification algorithm. Ranges from 'III' - 'II' - 'I' - '0'.
     * @param mixed $hasCHF as true or false depending if it has Chronic Heart Failure or not
     * @param mixed $chagasSuggEcg as true or false depending if there were Chagas Suggestive finds (for Kuschnir) in the ECG
     * @param mixed $hasCardiomegaly as true or false depending if it has Cardiomegaly
     * @return string as the classification output or null if it wasn't able to classify
     */
    public static function getKuschnir($hasCHF, $chagasSuggEcg, $hasCardiomegaly): string|null
    {

        if ($hasCHF) {
            return "III";
        } else if ($hasCardiomegaly) {
            return "II";
        } else if ($chagasSuggEcg) {
            return "I";
        } else if (!$hasCHF || !$chagasSuggEcg || !$hasCardiomegaly) {
            return "0";
        }

        return null;

    }

    /**
     * 2nd Brazilian Consensus classification algorithm. Ranges from "D" - "C" - "B2" - "B1" - "A" - "0".
     * @param mixed $hasCHF as true or false depending if it has Chronic Heart Failure or not
     * @param mixed $CHFtype as "compensated" or "advanced" regarding NYHA status (NYHA IV for advanced and III, II or I for compensated)
     * @param mixed $hasAbnormalEco as ture or false depending if it has an abnormal considered ecocardiography
     * @param mixed $lvef as the % representing Left Ventricular Ejection Fraction measure
     * @param mixed $chagasSuggEcg as true or false depending if there were Chagas Suggestive finds (for 2nd Brazilian Consensus) in the ECG
     * @return string as the classification output or null if it wasn't able to classify
     */
    public static function get2ndBrazilian($hasCHF, $CHFtype, $hasAbnormalEco, $lvef, $chagasSuggEcg): string|null
    {

        if ($CHFtype == "advanced") {
            return "D";
        } else if ($hasCHF || $CHFtype == "compensated") {
            return "C";
        } else if ($lvef !== null && $lvef < 45) {
            return "B2";
        } else if (($lvef >= 45 && $hasAbnormalEco) || $hasAbnormalEco) {
            return "B1";
        } else if ($chagasSuggEcg) {
            return "A";
        } else if (!$hasCHF || !$chagasSuggEcg || !$hasAbnormalEco) {
            return "0";
        }

        return null;

    }

    /**
     * I Latin American classification algorithm. Ranges from "D" - "C" - "B2" - "B1" - "A".
     * @param mixed $hasCHF as true or false depending if it has Chronic Heart Failure or not
     * @param mixed $CHFtype as "compensated" or "advanced" regarding NYHA status (NYHA IV for advanced and III, II or I for compensated)
     * @param mixed $hasAbnormalEco as ture or false depending if it has an abnormal considered ecocardiography
     * @param mixed $lvef as the % representing Left Ventricular Ejection Fraction measure
     * @param mixed $chagasSuggEcg as true or false depending if there were Chagas Suggestive finds (for Latin American) in the ECG
     * @param mixed $hasCardiomegaly as true or false depending if it has Cardiomegaly
     * @return string as the classification output or null if it wasn't able to classify
     */
    public static function getLatinAmerican($hasCHF, $CHFtype, $hasAbnormalEco, $lvef, $chagasSuggEcg, $hasCardiomegaly): string|null
    {

        if ($CHFtype == "advanced") {
            return "D";
        } else if ($hasCHF || $CHFtype == "compensated") {
            return "C";
        } else if ($lvef !== null && $lvef < 45) {
            return "B2";
        } else if ($chagasSuggEcg || ($hasAbnormalEco && $lvef >= 45) || $hasCardiomegaly) {
            return "B1";
        } else if (!$hasCHF || !$chagasSuggEcg || !$hasAbnormalEco || !$hasCardiomegaly) {
            return "A";
        }

        return null;

    }

    /**
     * SBC classification algorithm. Ranges from "D" - "C" - "B2" - "B1" - "A".
     * @param mixed $hasCHF as true or false depending if it has Chronic Heart Failure or not
     * @param mixed $nyha as the 'raw' value of the New York Heart Association ('nyha1', 'nyha2', 'nyha3', 'nyha4')
     * @param mixed $hasCardiomegaly as true or false depending if it has Cardiomegaly
     * @param mixed $lvef as the % representing Left Ventricular Ejection Fraction measure
     * @param mixed $hasCVA as true or false depending if Complex Ventricular Arrhythmias were found
     * @param mixed $hasAbnormalEco as ture or false depending if it has an abnormal considered ecocardiography
     * @param mixed $chagasSuggEcg as true or false depending if there were Chagas Suggestive finds (for SBC) in the ECG
     * @return string as the classification output or null if it wasn't able to classify
     */
    public static function getSBC($hasCHF, $nyha, $hasCardiomegaly, $lvef, $hasCVA, $hasAbnormalEco, $chagasSuggEcg): string|null
    {

        if ($lvef !== null && $lvef >= 0 && $lvef <= 25) {
            return "D";
        } else if (($nyha == "nyha2" || $nyha == "nyha3" || $nyha == "nyha4") || $hasCVA || ($lvef >= 26 && $lvef <= 40)) {
            return "C";
        } else if (($lvef >= 41 && $lvef <= 54) || $hasCardiomegaly) {
            return "B2";
        } else if (($hasCHF || $nyha == "nyha1") || $chagasSuggEcg || ($hasAbnormalEco && $lvef >= 55) || $hasAbnormalEco) {
            return "B1";
        } else if (!$chagasSuggEcg || !$hasAbnormalEco) {
            return "A";
        }

        return null;

    }

}

?>