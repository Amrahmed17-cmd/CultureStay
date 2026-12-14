<?php
require_once __DIR__.'/../include/DatabaseClass.php';

// Parent for all models

class Model{

    protected $db;

    public function __construct(){
        $this->db = new Database();
    }

    public function validate($data){
        return array();
    }
    protected function requireFields($data, $fields)
    {
        $errors = array();

        foreach ($fields as $field) {
            if (!isset($data[$field]) || trim($data[$field]) == '') {
                $errors[$field] = 'This field is required.';
            }
        }

        return $errors;
    }
}
?>