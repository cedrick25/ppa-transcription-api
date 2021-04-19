<?php
defined('BASEPATH') OR exit('No direct script access allowed');
header("Access-Control-Allow-Origin: *");
class User_types_model extends MY_Model {

    public function __construct()
    {
        parent::__construct();
        $this->primary_key = 'USER_TYPE_ID';
        $this->tbl         = 'user_types';
        
    }
}
