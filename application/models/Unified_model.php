<?php
defined('BASEPATH') OR exit('No direct script access allowed');
header("Access-Control-Allow-Origin: *");
class Unified_model extends CI_model {
    public function create_user_accounts($fields, $return = true)
    {
        $db2 = $this->load->database('unified', TRUE);
        $db2->insert('users', $fields);
        
    }
    public function create_system_codes($fields, $return = true)
    {
        $db2 = $this->load->database('unified', TRUE);
        $db2->insert('system_codes', $fields);
        
    }
    public function create_field_office($fields, $return = true)
    {
        $db2 = $this->load->database('unified', TRUE);
        $db2->insert('field_office', $fields);
        
    }
}
