<?php
defined('BASEPATH') OR exit('No direct script access allowed');
header("Access-Control-Allow-Origin: *");
class Email_model extends MY_Model {

    public function __construct()
    {
        parent::__construct();
    }
    public function email(){
        echo "test";
    }
}
