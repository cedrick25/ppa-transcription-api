<?php
defined('BASEPATH') OR exit('No direct script access allowed');
header("Access-Control-Allow-Origin: *");
class user_details_model extends MY_Model {

    public function __construct()
    {
        parent::__construct();
        $this->primary_key = 'user_detail_id';
        $this->tbl         = 'user_details';
        
    }
}
