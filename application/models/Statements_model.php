<?php
defined('BASEPATH') OR exit('No direct script access allowed');
header("Access-Control-Allow-Origin: *");
class Statements_model extends MY_Model {

    public function __construct()
    {
        parent::__construct();
        $this->primary_key = 'statement_id';
        $this->tbl         = 'statements';
        
    }
}
