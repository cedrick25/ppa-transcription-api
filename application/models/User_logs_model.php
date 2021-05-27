<?php
defined('BASEPATH') OR exit('No direct script access allowed');
header("Access-Control-Allow-Origin: *");
class User_logs_model extends MY_Model {

    public function __construct()
    {
        parent::__construct();
        $this->primary_key = 'UL_ID';
        $this->tbl         = 'user_logs';
        
    }
}
