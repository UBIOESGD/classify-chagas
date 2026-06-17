<?php
require_once dirname(__DIR__) . '/utils/Classifier.php';

/*
 * PARAMETERS REFERENCE GUIDE - Also present in tests/README.md
 * (Use these values in tests/params.json)
 *
 * symptoms:  ["no-symptoms"], ["no-chf"], ["chf"] (array format, multiple values allowed)
 *
 * ecg:       ["normal"], ["sinus_brad"] (Sinus bradycardia 41-50 bpm), ["heart_rate_40"] (Bradycardia <= 40 bpm),
 *            ["sinus_node"], ["sinus_arrhythmia"], ["sinus_tachycardia"], ["migratory_atrial"],
 *            ["af_flutter"], ["pacemaker"], ["ves"], ["cva"], ["first_degree_avb"], ["irbb"], ["lafb"],
 *            ["other_avb"], ["bbb"], ["st_t_changes"], ["t_changes"], ["low_voltage"], ["inactive_areas"],
 *            ["qrs_deviation_left"] (QRS axis deviation to the left) (array format, multiple values allowed)
 *
 * xray:      "normal" / "cardiomegaly"
 *
 * nyha:      "nyha1" / "nyha2" / "nyha3" / "nyha4" (ONLY IF symptoms contains "chf")
 *
 * ecocardio: "normal" / "abnormal"
 *
 * lvef:      1-100 (numeric value)
 *
 * mri:       "normal" / "myocardial-f"
 */

// LOADING FILE
$inputFile = __DIR__ . '/params.json';
if (!file_exists($inputFile)) {
    die("ERROR: Input file '$inputFile' not found. Please create it first.\n");
}

// DECODING THE JSON FILE
echo "Loading parameters from file: $inputFile\n";
$jsonContent = file_get_contents($inputFile);
$params = json_decode($jsonContent, true);
if ($params === null && json_last_error() !== JSON_ERROR_NONE) {
    die("ERROR: Invalid JSON file content: " . json_last_error_msg() . "\n");
}

// EXEC
$result = Classifier::classify($params);

// CHECK USED PARAMS
echo "\n=== TEST PARAMS ===\n";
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

    $displayVal = $value;
    if ($value === null) {
        $displayVal = "Cannot determine which classification based on the parameter inputs";
    } elseif ($value === "none") {
        $displayVal = "Not enough info for this classification system. Symptoms and ECG/X-Ray are mandatory to get an output";
    }

    switch ($classification) {
        case 'kuschnir':
            echo "KUSCHNIR: " . $displayVal . "\n";
            break;
        case 'brazilian':
            echo "2ND BRAZILIAN: " . $displayVal . "\n";
            break;
        case 'latinAmerican':
            echo "LATIN AMERICAN: " . $displayVal . "\n";
            break;
        case 'sbc':
            echo "SBC: " . $displayVal . "\n";
            break;
    }
}