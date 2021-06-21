<?php
defined('BASEPATH') OR exit('No direct script access allowed');
header("Access-Control-Allow-Origin: *");
class Position_model extends MY_Model {

    public function __construct()
    {
        parent::__construct();
        $this->primary_key = 'position_id';
        $this->tbl         = 'position';
    }
}
