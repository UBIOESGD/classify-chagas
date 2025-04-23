<?php
/**
 * Script that upon run will try to load a CSV file in the same folder with a pre-built format
 * to battery test and compare human thought "vs" Classifier class algorythm in multiple use cases.
 * Depending on the check, it will either write true or false in the "passed" column of the CSV.
 * @author UBIOESGD 
 */

 // Attributes
 $filename = "data.csv";
 $exportname = "outcome.csv";

 // We check if the file exists and is readable
 if (file_exists($filename) && is_readable($filename) && is_writable($filename)) {

    // We open the file and read it
    if (($file = fopen($filename, "r"))) {
        //TODO
    }

 } else {
    echo "ERROR: File '$filename' does not exist or it's not readable/writable. Verify that the file exists or its permissions and try again.";
 }

?>