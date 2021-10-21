<?php
defined('BASEPATH') OR exit('No direct script access allowed');
header("Access-Control-Allow-Origin: *");
class Users_model extends CI_model {

    public function isActive($payload){
        $users = $this->load->database('unified', TRUE);
        $query = $users->query("SELECT * FROM USERS WHERE USER_ID = '".$payload->USER_ID."' and USER_SESSION='1'");
        // echo $query;
        if($query){
            if($query->num_rows() > 0){
                $data = $query->result();
                    $response = array('status' => 'SUCCESS',
                        'message' => ' Success');
                return json_encode($response);
            }else{
                    $response = array('status' => 'FAILED',
                        'message' => 'Fail');
                return json_encode($response);
        
            }
        }else{
                $response = array('status' => 'ERROR',
                                'message' => 'ERROR FETCHING RECORDS');
                return json_encode($response);
        }
    }

    public function checkUserEmailExist($payload){
        header('Content-Type: application/json');
        // $users = $this->load->database('unified', TRUE);
        $query =  $this->db->query("SELECT * FROM user_accounts WHERE email_address = '".$payload->USER_EMAIL."'");
        #echo $query;
        if($query){
            if($query->num_rows() > 0){
                $data = $query->result();
                $ret = $query->row();
                    $response = array('status' => 'SUCCESS',
                        'message' => ' Success',
                        'user_id' => $ret->user_account_id
                        );
                return json_encode($response);
            }else{
                    $response = array('status' => 'FAILED',
                          'message' => 'Fail');
                return json_encode($response);
        
            }
        }else{
                $response = array('status' => 'ERROR',
                                  'message' => 'ERROR FETCHING RECORDS');
                return json_encode($response);
        }
    }


    public function UpdateUserByEmail($payload){
        header('Content-Type: application/json');
        
        $update = array();
        $updateDetails = array();
        if(isset($payload->USER_STATUS) && ($payload->USER_STATUS != "")){
            $update = array_merge($update,  array("status"=>$payload->USER_STATUS));
        }

        if(isset($payload->USER_LEVEL_ID) && ($payload->USER_LEVEL_ID != "")){
            $update = array_merge($update,  array("user_types"=>$payload->USER_LEVEL_ID));
        }

        if(isset($payload->FIELD_OFFICE_ID) && ($payload->FIELD_OFFICE_ID != "")){
            $update = array_merge($update,  array("field_office_id"=>$payload->FIELD_OFFICE_ID));
        }

        if(isset($payload->USER_POSITION_ID) && ($payload->USER_POSITION_ID != "")){
            $update = array_merge($update,  array("position_id"=>$payload->USER_POSITION_ID));
        }

        if(isset($payload->USER_PASS) && ($payload->USER_PASS != "")){
            $update = array_merge($update,  array("password"=>$this->encryption->encrypt($payload->USER_PASS)));
        }


        // $users = $this->load->database('unified', TRUE);

        // $users->reconnect();
        $this->db->where('USER_EMAIL',$payload->USER_EMAIL);
        if($this->db->update('user_accounts', $update)){
            $response = array('status' => 'SUCCESS',
                            'message' => 'SUCCESSFULLY UPDATING USER'
                            );
            return json_encode($response);

            $query  = $this->db->query("SELECT * FROM user_accounts WHERE email_address = '".$payload->USER_EMAIL."'");
            $ret    = $query->row();

            if(isset($payload->USER_FNAME) && ($payload->USER_FNAME != "")){
                $updateDetails = array_merge($updateDetails,  array("first_name"=>$payload->USER_FNAME));
            }
            if(isset($payload->USER_MNAME) && ($payload->USER_MNAME != "")){
                $updateDetails = array_merge($updateDetails,  array("middle_name"=>$payload->USER_MNAME));
            }
            if(isset($payload->USER_LNAME) && ($payload->USER_LNAME != "")){
                $updateDetails = array_merge($updateDetails,  array("last_name"=>$payload->USER_LNAME));
            }
            if(isset($payload->USER_CONTACT) && ($payload->USER_CONTACT != "")){
                $updateDetails = array_merge($updateDetails,  array("contact_number"=>$payload->USER_CONTACT));
            }
            $updateDetails = array_merge($updateDetails,  array("user_account_id"=>$ret->user_account_id));
            $this->db->where('USER_EMAIL',$payload->USER_EMAIL);
            $this->db->update('user_details', $update);

        }else{
            $response = array('status' => 'ERROR',
                            'message' => 'FAILED USER STATION');
                            #'error_code' => mysqli_error($this->con));
            return json_encode($response);
        }
    }



    public function AddUser($payload){
        header('Content-Type: application/json');
        // user
        $datenow = date("Y-m-d H:i:s");

        $data = array(	"email_address"     => $payload->USER_EMAIL,
                        "password"          =>	$this->encryption->encrypt($payload->USER_PASS),
                        "position_id"       => $payload->USER_POSITION_ID,
                        "field_office_id"   => $payload->FIELD_OFFICE_ID,
                        "user_type_id"      => $payload->USER_LEVEL_ID,
                        "status"            => $payload->STATUS
                        );
        
        $this->db->insert('user_accounts', $data);

        $data2 = array(	"first_name"        => $payload->USER_FNAME,
                        "middle_name"       => $payload->USER_MNAME,
                        "last_name"         => $payload->USER_LNAME,
                        "contact_number"    => $payload->USER_CONTACT,
                        "user_account_id"   => $this->db->insert_id(),
        );

        if($this->db->insert('user_details', $data2)){

            $response = array('status' => 'SUCCESS',
                            'message' => 'USER ADDED SUCCESSFULLY',
                            );
            return json_encode($response);

        }else{
            $response = array('status' => 'ERROR',
                            'message' => 'FAILED ADDING USER');
            return json_encode($response);
        }
    }



    public function doLogout($payload){
        header('Content-Type: application/json');
        
        $update = array();
        
        $update = array_merge($update,  array("USER_SESSION"=>"0"));
        
        $users = $this->load->database('unified', TRUE);
        $users->reconnect();
        $users->where('USER_EMAIL',$payload->USER_EMAIL);
        if($users->update('USERS', $update)){
            $response = array('status' => 'SUCCESS',
                            'message' => 'SUCCESSFULLY UPDATING USER'
                            );
            return json_encode($response);
        }else{
            $response = array('status' => 'ERROR',
                            'message' => 'FAILED USER STATION');
                            #'error_code' => mysqli_error($this->con));
            return json_encode($response);
        }
    }
}