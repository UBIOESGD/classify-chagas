<?php
require_once 'utils/Classifier.php';

// PARAM ARRAY (do not set the key or set to null for no value)
$params = array(

    "symptoms" => ["chf"],              // ["no-symptoms"], ["no-chf"], ["chf"] (array format, multiple values allowed)

    "ecg" => ["bbb", "cva"],            // ["normal"], ["sinus_brad"], ["heart_rate_40"], ["sinus_node"], ["sinus_arrhythmia"],
    // ["sinus_tachycardia"], ["migratory_atrial"], ["af_flutter"], ["pacemaker"],
    // ["ves"], ["cva"], ["first_degree_avb"], ["irbb"], ["lafb"],
    // ["other_avb"], ["bbb"], ["st_t_changes"], ["t_changes"],
    // ["low_voltage"], ["inactive_areas"] (array format, multiple values allowed)

    "xray" => "cardiomegaly",           // "normal" / "cardiomegaly"

    "nyha" => "nyha4",                  // "nyha1" / "nyha2" / "nyha3" / "nyha4" (ONLY IF symptoms -> ["chf"] present)

    "ecocardio" => "abnormal",          // "normal" / "abnormal"

    "lvef" => "20",                     // 1-100 (numeric value)

    "mri" => "myocardial-f"             // "normal" / "myocardial-f"

);

// EXEC
$result = Classifier::classify($params);

// CHECK USED PARAMS
echo "=== TEST PARAMS ===\n";
echo "Symptoms: " . (isset($params["symptoms"]) ? implode(", ", $params["symptoms"]) : "null") . "\n";
echo "ECG: " . (isset($params["ecg"]) ? implode(", ", $params["ecg"]) : "null") . "\n";
echo "X-Ray: " . ($params["xray"] ?? "null") . "\n";
echo "NYHA: " . ($params["nyha"] ?? "null") . "\n";
echo "Eco: " . ($params["ecocardio"] ?? "null") . "\n";
echo "LVEF: " . ($params["lvef"] ?? "null") . "\n";
echo "MRI: " . ($params["mri"] ?? "null") . "\n";
echo "\n";

// RESULTS
echo "=== RESULTS ===\n";
echo "Assumptions taken: " . ($result["assumptions"] ? "Yes" : "No") . "\n";
foreach ($result as $classification => $value) {
    if ($classification === "assumptions")
        continue; // skip non-classification key
    switch ($classification) {
        case 'kuschnir':
            echo "KUSCHNIR: " . ($value === "none" ? "Not enough info" : $value) . "\n";
            break;
        case 'brazilian':
            echo "BRAZILIAN: " . ($value === "none" ? "Not enough info" : $value) . "\n";
            break;
        case 'latinAmerican':
            echo "LATIN AMERICAN: " . ($value === "none" ? "Not enough info" : $value) . "\n";
            break;
        case 'sbc':
            echo "SBC: " . ($value === "none" ? "Not enough info" : $value) . "\n";
            break;
    }
}