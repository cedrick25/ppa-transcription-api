<?php
defined('BASEPATH') OR exit('No direct script access allowed');
header("Access-Control-Allow-Origin: *");
class Field_office_model extends MY_Model {

    public function __construct()
    {
        parent::__construct();
        $this->primary_key = 'ID';
        $this->tbl         = 'field_office';
        
    }
}
