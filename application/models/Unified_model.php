<?php
defined('BASEPATH') OR exit('No direct script access allowed');
header("Access-Control-Allow-Origin: *");
class Unified_model extends CI_model {
    public function create_user_accounts($fields, $return = true)
    {
        $unified_db = $this->load->database('unified', TRUE);
        $unified_db->insert('users', $fields);
    }
    public function get_user($email)
    {
        $unified_db = $this->load->database('unified', TRUE);
        $where = [
            'USER_EMAIL' => $email,
        ];
        $unified_db->where($where);
        $sql = $unified_db->get('users');
        
        if($sql->num_rows() > 0 )
        {
            $response = array(
                'status' => 'SUCCESS',
                'message' => 'SUCCESS FETCHING DATA',
                'payload' => $sql->row(),
            );
        }else{
            $response = array(
                'status' => 'ERROR',
                'message' => 'NO DATA',
            );
        }
        return $response;
    }
    
    public function update_user($unifiedData, $user_id)
    {
        $unified_db = $this->load->database('unified', TRUE);
        $unified_db->where('USER_ID', $user_id);
        $sql = $unified_db->update('users', $unifiedData);
        
    }
    
    // public function create_system_codes($fields, $return = true)
    // {
    //     $unified_db = $this->load->database('unified', TRUE);
    //     $unified_db->insert('system_codes', $fields);
        
    // }
    // public function create_field_office($fields, $return = true)
    // {
    //     $unified_db = $this->load->database('unified', TRUE);
    //     $unified_db->insert('field_office', $fields);
        
    // }
}
