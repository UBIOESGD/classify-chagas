<?php  
/**
 * View Loader class.
 * @author UBIOESGD
 */
class ViewLoader {
    
    function __construct() {
    }
 
    /**
     * Shows the template view with the provided information.
     * @param $template template for the view.
     * @param $params associative array of parameters that have to be passed to the template.
     * @return boolean. In case of error, it returns false.
     */
    public function show($template, $params = array()) {

        // Build template path.
        $path = 'components/' . $template;
        
        // If the file cannot be found, triggers an error.
        if (!file_exists($path)) {
            trigger_error ('Component `' . $path . '` does not exist.', E_USER_NOTICE);
            return false;
        }

        // Includes the component template to the index, "generating" its content
        include($path);
        return true;

    }

}