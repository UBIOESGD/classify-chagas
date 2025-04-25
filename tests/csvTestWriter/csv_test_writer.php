<?php
/**
 * Script that upon run will try to load a CSV file in the same folder with a pre-built format
 * to battery test and compare human thought "vs" Classifier class algorythm in multiple use cases.
 * Depending on the check, it will either write true or false in the "passed" column of the CSV.
 * @author UBIOESGD 
 */

// Include the Classifier class
require_once '/home/cacara/proj/chagas-tool/utils/Classifier.php';

// Attributes
$filename = "data.csv";
$exportname = "outcome.csv";

// We check if the file exists and is readable
if (file_exists($filename) && is_readable($filename) && is_writable(dirname($filename))) {

    // We open the file and read it
    if (($file = fopen($filename, "r"))) {
        
        // Create output file
        $output = fopen($exportname, "w");
        
        // Initialize row counter
        $rowCount = 0;
        
        // Process CSV row by row
        while (($row = fgetcsv($file)) !== false) {
            // For the header row, just write it to output with added column if needed
            if ($rowCount === 0) {
                // Check if PASSED? column exists already
                $lastColIndex = count($row) - 1;
                if ($row[$lastColIndex] !== "PASSED?") {
                    $row[] = "PASSED?";
                }
                fputcsv($output, $row);
                $rowCount++;
                continue;
            }
            
            // Parse data row
            $id = $row[0];
            $symptoms = !empty($row[1]) ? explode(',', str_replace(' ', '', $row[1])) : [];
            $ecg = !empty($row[2]) ? explode(',', str_replace(' ', '', $row[2])) : [];
            $xray = $row[3];
            $nyha = $row[4] !== "null" ? $row[4] : "";
            $ecocardio = $row[5];
            $lvef = $row[6];
            $mri = $row[7];
            
            // Expected classifications 
            $expectedKuschnir = $row[9];
            $expectedBrazilian = $row[10];
            $expectedLatinAmerican = $row[11];
            $expectedSBC = $row[12];
            
            // Format parameters for Classifier
            $params = [
                "symptoms" => array_map(function($symptom) {
                    // Ensure "chf" values are properly formatted
                    if (strpos($symptom, 'chf') !== false) {
                        return "chf";
                    } else if ($symptom === "no-symptoms") {
                        return "no-symptoms"; 
                    } else {
                        return "no-chf";
                    }
                }, $symptoms),
                "ecg" => $ecg,
                "xray" => $xray,
                "nyha" => $nyha,
                "ecocardio" => $ecocardio,
                "lvef" => $lvef,
                "mri" => $mri
            ];
            
            // Clean empty values
            foreach ($params as $key => $value) {
                if (empty($value)) {
                    unset($params[$key]);
                }
            }
            
            // Classify using the Classifier class
            $classifications = Classifier::classify($params);
            
            // Compare with expected results
            $allPassed = true;
            
            // Check each classification against expected values
            if ($classifications["kuschnir"] !== $expectedKuschnir) {
                $allPassed = false;
            }
            
            if ($classifications["brazilian"] !== $expectedBrazilian) {
                $allPassed = false;
            }
            
            if ($classifications["latinAmerican"] !== $expectedLatinAmerican) {
                $allPassed = false;
            }
            
            if ($classifications["sbc"] !== $expectedSBC) {
                $allPassed = false;
            }
            
            // Add pass/fail result to row
            $lastColIndex = count($row) - 1;
            if ($row[$lastColIndex] === "") {
                $row[$lastColIndex] = $allPassed ? "true" : "false";
            } else {
                $row[] = $allPassed ? "true" : "false";
            }
            
            // Write row to output file
            fputcsv($output, $row);
            
            // Debug output
            /*
            echo "Row $rowCount:\n";
            echo "Input: " . print_r($params, true) . "\n";
            echo "Expected: K:$expectedKuschnir, B:$expectedBrazilian, LA:$expectedLatinAmerican, SBC:$expectedSBC\n";
            echo "Got: K:{$classifications['kuschnir']}, B:{$classifications['brazilian']}, LA:{$classifications['latinAmerican']}, SBC:{$classifications['sbc']}\n";
            echo "Passed: " . ($allPassed ? "true" : "false") . "\n\n";
            */
            
            $rowCount++;
        }
        
        echo "Processing complete. $rowCount rows processed and written to $exportname\n";
        
    } else {
        echo "ERROR: Could not open file '$filename' for reading.\n";
    }

} else {
    echo "ERROR: File '$filename' does not exist or it's not readable/writable. Verify that the file exists or its permissions and try again.\n";
}
?>