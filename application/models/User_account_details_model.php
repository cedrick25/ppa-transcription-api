<?php
defined('BASEPATH') OR exit('No direct script access allowed');
header("Access-Control-Allow-Origin: *");
class User_account_details_model extends MY_Model {

    public function __construct()
    {
        parent::__construct();
        $this->primary_key = 'UAD_ID';
        $this->tbl         = 'user_account_details';
        
    }
}
