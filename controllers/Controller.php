<?php
require_once "utils/ViewLoader.php";
require_once "utils/FormRetriever.php";

    /**
     * Controller class that processes the actions sent by server (GET/POST)
     * @author UBIOESGD
     */
    class Controller {

        // Attributes
        private $view; // viewLoader
        private $action; // action sent by server

        // Constructor
        public function __construct() {
            $this->view = new ViewLoader();
        }

        // Process the request
        public function processRequest() {

            // Resets the action and gets it again (if sent by GET will get it by GET, if not by POST)
            $this->action = "";
            if (filter_has_var(INPUT_POST, 'action')) {
                $this->action = filter_input(INPUT_POST, 'action'); 
            }
            if (filter_has_var(INPUT_GET, 'action')) {
                $this->action = filter_input(INPUT_GET, 'action'); 
            }

            // Switch case for case/action decider
            switch ($this->action) {
                case "showForm":
                    $this->showForm();
                    break;
                case "classificationSubmit";
                    $this->classificationSubmit();
                    break;
                case "about":
                    $this->about();
                    break;
                case "cookie-policy":
                    $this->cookiePolicy();
                    break;
                default: // default case
                    $this->showForm();
                    break;
            }

        }

        // ACTION FUNCTIONS

        /**
         * Shows the classification form.
         */
        public function showForm() {
            $this->view->show("form.php");
        }

        /**
         * Retrieves the data from the form and shows the results component.
         */
        public function classificationSubmit(){
            // var_dump($_POST);
            // exit;
            $params["data"] = FormRetriever::getData();
            $this->view->show("results.php", $params);
        } 

        /**
         * Shows the about page.
         */
        public function about() {
            $this->view->show("about.php");
        }

        /**
         * Shows the Cookie Policy page.
         */
        public function cookiePolicy() {
            $this->view->show("cookie-policy.php");
        }

    }
?>