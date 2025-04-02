<?php
require_once 'utils/Classifier.php';

// PARAM ARRAY (set "null" for no value)
$params = array(

    "symptoms" => ["chf"],              // ["no-symptoms"], ["no-chf"], ["chf"] (array format)

    "ecg" => ["svt", "nsvt"],                   // ["normal"], ["svt"], ["sinus-brad"], ["inactive-zones"], etc. (array format)

    "xray" => "cardiomegaly",                 // "normal" / "cardiomegaly"

    "nyha" => "nyha4",                     // "nyha1" / "nyha2" / "nyha3" / "nyha4" (ONLY IF symptoms -> ["chf"] present)

    "ecocardio" => "abnormal",            // "normal" / "abnormal"

    "lvef" => "20",                       // 1-100 (numeric value)

    "mri" => "myocardial-f"                       // "normal" / "myocardial-f"
    
);

// EXEC
$result = Classifier::classify($params);

// CHECK USED PARAMS
echo "=== TEST PARAMS ===\n";
echo "Symptoms: " . ($params["symptoms"] ? implode(", ", $params["symptoms"]) : "null") . "\n";
echo "ECG: " . ($params["ecg"] ? implode(", ", $params["ecg"]) : "null") . "\n";
echo "X-Ray: " . ($params["xray"] ?: "null") . "\n";
echo "NYHA: " . ($params["nyha"] ?: "null") . "\n";
echo "Ecocardiograma: " . ($params["ecocardio"] ?: "null") . "\n";
echo "LVEF: " . ($params["lvef"] ?: "null") . "\n";
echo "MRI: " . ($params["mri"] ?: "null") . "\n";
echo "\n";

// RESULTS
echo "=== RESULTS ===\n";
foreach ($result as $classification => $value) {
    $cleanValue = strip_tags($value); // clean up html tags
    switch ($classification) {
        case 'kuschnir':
            echo "KUSCHNIR: $cleanValue\n";
            break;
        case 'brazilian':
            echo "BRAZILIAN: $cleanValue\n";
            break;
        case 'latinAmerican':
            echo "LATIN AMERICAN: $cleanValue\n";
            break;
        case 'sbc':
            echo "SBC: $cleanValue\n";
            break;
    }
}