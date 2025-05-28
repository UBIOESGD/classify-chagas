<?php
/**
 * Script simplificado para probar clasificaciones contra CSV
 * Genera flags individuales para cada clasificación
 * @author UBIOESGD 
 */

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
while (($row = fgetcsv($input)) !== false) { // mentre que la row rebuda no sigui false, es a dir, que no s'acabi
    
    // HEADER ROW PROCESSING
    if ($rowCount === 0) {
        $row = array_merge($row, ["passedKuschnir", "passedBrazilian", "passedLatinAmerican", "passedSBC"]);
        fputcsv($output, $row);
        $rowCount++;
        continue;
    }
    
    // PARSE ROW DATA
    $symptoms = !empty($row[1]) ? explode(',', str_replace(' ', '', $row[1])) : [];
    $params = [
        "symptoms" => array_map(fn($s) => strpos($s, 'chf') !== false ? "chf" : ($s === "no-symptoms" ? "no-symptoms" : "no-chf"), $symptoms),
        "ecg" => !empty($row[2]) ? explode(',', str_replace(' ', '', $row[2])) : [],
        "xray" => $row[3],
        "nyha" => $row[4] !== "null" ? $row[4] : "",
        "ecocardio" => $row[5],
        "lvef" => $row[6],
        "mri" => $row[7]
    ];
    
    // REMOVAL OF EMPTY VALUES
    $params = array_filter($params, fn($v) => !empty($v));
    
    // GET THE CLASSIFICATIONS
    $classifications = Classifier::classify($params);
    
    // COMPARE VALUES AND ADD FLAGS
    $row[] = $classifications["kuschnir"] === $row[9] ? "true" : "false";
    $row[] = $classifications["brazilian"] === $row[10] ? "true" : "false";
    $row[] = $classifications["latinAmerican"] === $row[11] ? "true" : "false";
    $row[] = $classifications["sbc"] === $row[12] ? "true" : "false";
    
    // WRITE IN CSV AND COUNT THE ROW AS PROCESSED
    fputcsv($output, $row);
    $rowCount++;
}

fclose($input); // close input file
fclose($output); // close output file

echo "Processing complete. $rowCount rows processed into $exportname\n"; // tell the user

?>