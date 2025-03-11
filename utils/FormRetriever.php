<?php

    /**
     * Classification form data retriever class.
     * @author UBIOESGD
     */
    class FormRetriever {

        /**
         * Validates and gets the data sent by POST of the classification form.
         * @return [] as the array with the given data or null if data is not present and valid
         */
        public static function getData() {

            $dataRetrieved = [];

            // Retrieve data individually by POST
            if (filter_has_var(INPUT_POST, "symptoms")) {
                $symptoms = filter_input(INPUT_POST, "symptoms", FILTER_DEFAULT, FILTER_REQUIRE_ARRAY);
                if (!$symptoms) {
                    $symptoms = []; 
                }
            }
        
            if (filter_has_var(INPUT_POST, "ecg")) {
                $ecg = filter_input(INPUT_POST, "ecg", FILTER_DEFAULT, FILTER_REQUIRE_ARRAY); 
                if (!$ecg) {
                    $ecg = [];
                }
            }

            if (filter_has_var(INPUT_POST, "xray")) {
                $xray = filter_input(INPUT_POST, "xray"); 
            }

            if (filter_has_var(INPUT_POST, "nyha")) {
                $nyha = filter_input(INPUT_POST, "nyha");
            }

            if (filter_has_var(INPUT_POST, "ecocardio")) {
                $ecocardio = filter_input(INPUT_POST, "ecocardio");
            } 

            if (filter_has_var(INPUT_POST, "lvef")) {
                $lvef = filter_input(INPUT_POST, "lvef");
            }

            if (filter_has_var(INPUT_POST, "mri")) {
                $mri = filter_input(INPUT_POST, "mri");
            }
            
            // Assign the retrieved data to the params
            $dataRetrieved["symptoms"] = $symptoms;
            $dataRetrieved["ecg"] = $ecg;
            $dataRetrieved["xray"] = $xray;
            $dataRetrieved["nyha"] = $nyha;
            $dataRetrieved["ecocardio"] = $ecocardio;
            $dataRetrieved["lvef"] = $lvef;
            $dataRetrieved["mri"] = $mri;

            return $dataRetrieved;

        }

    }

?>
