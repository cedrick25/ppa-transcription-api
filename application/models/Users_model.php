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
        $users = $this->load->database('unified', TRUE);
        $query =  $users->query("SELECT * FROM USERS WHERE USER_EMAIL = '".$payload->USER_EMAIL."'");
        #echo $query;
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


    public function UpdateUserByEmail($payload){
        header('Content-Type: application/json');
        
        $update = array();
        if(isset($payload->USER_STATUS) && ($payload->USER_STATUS != "")){
            $update = array_merge($update,  array("USER_STATUS"=>$payload->USER_STATUS));
        }
        if(isset($payload->USER_FNAME) && ($payload->USER_FNAME != "")){
            $update = array_merge($update,  array("USER_FNAME"=>$payload->USER_FNAME));
        }
        if(isset($payload->USER_MNAME) && ($payload->USER_MNAME != "")){
            $update = array_merge($update,  array("USER_MNAME"=>$payload->USER_MNAME));
        }
        if(isset($payload->USER_LNAME) && ($payload->USER_LNAME != "")){
            $update = array_merge($update,  array("USER_LNAME"=>$payload->USER_LNAME));
        }
        if(isset($payload->USER_NAME) && ($payload->USER_NAME != "")){
            $update = array_merge($update,  array("USER_NAME"=>$payload->USER_NAME));
        }

        if(isset($payload->USER_CONTACT) && ($payload->USER_CONTACT != "")){
            $update = array_merge($update,  array("USER_CONTACT"=>$payload->USER_CONTACT));
        }


        if(isset($payload->USER_PASS) && ($payload->USER_PASS != "")){
            $update = array_merge($update,  array("USER_PASS"=>md5($payload->USER_PASS)));
        }

        if(isset($payload->USER_LEVEL_ID) && ($payload->USER_LEVEL_ID != "")){
            $update = array_merge($update,  array("USER_LEVEL_ID"=>$payload->USER_LEVEL_ID));
        }

        if(isset($payload->FIELD_OFFICE) && ($payload->FIELD_OFFICE != "")){
            $update = array_merge($update,  array("FIELD_OFFICE"=>$payload->FIELD_OFFICE));
        }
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



    public function AddUser($payload){
        header('Content-Type: application/json');

        $datenow = date("Y-m-d H:i:s");
        $data = array(	"USER_FNAME" => $payload->USER_FNAME,
                        "USER_MNAME" => $payload->USER_MNAME,
                        "USER_LNAME" => $payload->USER_LNAME,
                        "USER_NAME" => $payload->USER_NAME,
                        "USER_CONTACT" => $payload->USER_CONTACT,
                        "USER_EMAIL" => $payload->USER_EMAIL,
                        "USER_PASS" =>	md5($payload->USER_PASS),
                        "USER_LEVEL_ID" => $payload->USER_LEVEL_ID,
                        "FIELD_OFFICE" => $payload->FIELD_OFFICE,
                        "USER_EXPIRY" => $payload->USER_EXPIRY,
                        "CREATED_DATE" => $datenow,
                        "CREATED_BY" => $payload->CREATED_BY,
                        "USER_STATUS" => $payload->STATUS
                        );
        $users = $this->load->database('unified', TRUE);

        if($users->insert('USERS', $data)){
            $response = array('status' => 'SUCCESS',
                            'message' => 'USER ADDED SUCCESSFULLY',
                            'USER_ID' =>  $users->insert_id()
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