<?php
require_once '../../utils/Classifier.php';

// FILE NAMES
$filename = "data.csv";
$exportname = "outcome.csv";

// COMPROBATION FOR THE FILE TO EXIST
if (!file_exists($filename) || !is_readable($filename)) {
    die("ERROR: File '$filename' does not exist or was not found. Are you running the script in the root of /csvTestWriter?\n");
}

// ATTRIBUTES
$input = fopen($filename, "r"); // open input file for reading
$output = fopen($exportname, "w"); // open output file for writing
$rowCount = 0; // counter of rows

// MAIN WHILE LOOP
while (($row = fgetcsv($input)) !== false) {
    
    // HEADER ROW PROCESSING
    if ($rowCount === 0) {
        $row = array_merge($row, ["passedKuschnir", "actualKuschnir", "passedBrazilian", "actualBrazilian", "passedLatinAmerican", "actualLatinAmerican", "passedSBC", "actualSBC"]);
        fputcsv($output, $row);
        $rowCount++;
        continue;
    }
    
    // SKIP EMPTY ROWS
    if (empty(trim($row[0])) || trim($row[0]) === '') {
        continue;
    }
    
    // PARSE ROW DATA
    $symptoms = [];
    if (!empty($row[1])) {
        $symptomList = explode(',', str_replace(' ', '', $row[1]));
        foreach ($symptomList as $symptom) {
            $symptom = trim($symptom);
            if ($symptom === 'chf') {
                $symptoms[] = 'chf';
            } elseif ($symptom === 'no-symptoms') {
                $symptoms[] = 'no-symptoms';
            } elseif ($symptom === 'no-chf') {
                $symptoms[] = 'no-chf';
            }
        }
    }
    
    $ecg = [];
    if (!empty($row[2])) {
        $ecgList = explode(',', str_replace([' ', '"'], '', $row[2]));
        foreach ($ecgList as $ecgItem) {
            $ecgItem = trim($ecgItem);
            if (!empty($ecgItem)) {
                $ecg[] = $ecgItem;
            }
        }
    }
    
    $params = [];
    
    // Add symptoms if not empty
    if (!empty($symptoms)) {
        $params["symptoms"] = $symptoms;
    }
    
    // Add ECG if not empty
    if (!empty($ecg)) {
        $params["ecg"] = $ecg;
    }
    
    // Add X-Ray if not empty
    if (!empty($row[3]) && $row[3] !== 'null') {
        $params["xray"] = $row[3];
    }
    
    // Add NYHA if not empty and not null
    if (!empty($row[4]) && $row[4] !== 'null') {
        $params["nyha"] = $row[4];
    }
    
    // Add Ecocardio if not empty
    if (!empty($row[5]) && $row[5] !== 'null') {
        $params["ecocardio"] = $row[5];
    }
    
    // Add LVEF if not empty (accept 0 as valid value)
    if (isset($row[6]) && $row[6] !== '' && $row[6] !== 'null') {
        $params["lvef"] = intval($row[6]);
    }
    
    // Add MRI if not empty
    if (!empty($row[7]) && $row[7] !== 'null') {
        $params["mri"] = $row[7];
    }
    
    // GET THE CLASSIFICATIONS
    $classifications = Classifier::classify($params);
    
    // COMPARE VALUES AND ADD FLAGS
    $expectedKuschnir = (isset($row[8]) && $row[8] !== '') ? $row[8] : null;
    $expectedBrazilian = (isset($row[9]) && $row[9] !== '') ? $row[9] : null;
    $expectedLatinAmerican = (isset($row[10]) && $row[10] !== '') ? $row[10] : null;
    $expectedSBC = (isset($row[11]) && $row[11] !== '') ? $row[11] : null;
    
    $actualKuschnir = (is_string($classifications["kuschnir"]) && strpos($classifications["kuschnir"], '<p') !== false) ? null : $classifications["kuschnir"];
    $actualBrazilian = (is_string($classifications["brazilian"]) && strpos($classifications["brazilian"], '<p') !== false) ? null : $classifications["brazilian"];
    $actualLatinAmerican = (is_string($classifications["latinAmerican"]) && strpos($classifications["latinAmerican"], '<p') !== false) ? null : $classifications["latinAmerican"];
    $actualSBC = (is_string($classifications["sbc"]) && strpos($classifications["sbc"], '<p') !== false) ? null : $classifications["sbc"];
    
    // Add comparison results
    if ($expectedKuschnir !== null && $actualKuschnir !== null) {
        $row[] = $actualKuschnir === $expectedKuschnir ? "true" : "false";
        $row["actualKuschnir"] = $actualKuschnir;
    } else {
        $row[] = ""; // No comparison possible
    }
    
    if ($expectedBrazilian !== null && $actualBrazilian !== null) {
        $row[] = $actualBrazilian === $expectedBrazilian ? "true" : "false";
        $row["actualBrazilian"] = $actualBrazilian;
    } else {
        $row[] = ""; // No comparison possible
    }
    
    if ($expectedLatinAmerican !== null && $actualLatinAmerican !== null) {
        $row[] = $actualLatinAmerican === $expectedLatinAmerican ? "true" : "false";
        $row["actualLatinAmerican"] = $actualLatinAmerican;
    } else {
        $row[] = ""; // No comparison possible
    }
    
    if ($expectedSBC !== null && $actualSBC !== null) {
        $row[] = $actualSBC === $expectedSBC ? "true" : "false";
        $row["actualSBC"] = $actualSBC;
    } else {
        $row[] = ""; // No comparison possible
    }
    
    // WRITE IN CSV AND COUNT THE ROW AS PROCESSED
    fputcsv($output, $row);
    $rowCount++;
}

fclose($input); // close input file
fclose($output); // close output file

echo "Processing complete. $rowCount rows processed into $exportname\n"; // tell the user

?>