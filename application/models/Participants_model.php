<?php
defined('BASEPATH') OR exit('No direct script access allowed');
header("Access-Control-Allow-Origin: *");
class Participants_model extends MY_Model {

    public function __construct()
    {
        parent::__construct();
        $this->primary_key = 'participant_id';
        $this->tbl         = 'participants';
        
    }
}
