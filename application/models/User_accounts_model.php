<?php
defined('BASEPATH') OR exit('No direct script access allowed');
header("Access-Control-Allow-Origin: *");
class User_accounts_model extends MY_Model {

    public function __construct()
    {
        parent::__construct();
        $this->primary_key = 'UA_ID';
        $this->tbl         = 'user_accounts';
        
        $this->load->library('Authorization_Token');
        $headers = $this->input->request_headers(); 

        $method = $this->router->fetch_method();  
        if(!empty($method ) && $method == 'logInCredentials'){

        }else{
            if(!isset($headers['Authorization'])){
                $response = array(
                    'status' => 'Failed',
                    'message' => 'Token not provided.'
                );
    
                echo json_encode($response);

                die;
            }else{
                $decodedToken = $this->authorization_token->validateToken($headers['Authorization']);
            }
    
            $decodedToken = $this->authorization_token->validateToken($headers['Authorization']);
            
            if(!$decodedToken['status'] == TRUE){
                
                $response = array(
                    'status' => 'Failed',
                    'message' => 'Invalid Token.'
                );
    
                echo json_encode($response);
    
                die;
            }
        }
    }
}
