<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Controller extends CI_Controller {

    function __construct() {
        parent::__construct();
        header('Access-Control-Allow-Origin: *');
        header("Access-Control-Allow-Headers: *");
        header('Access-Control-Allow-Credentials: true');
		header('Access-Control-Max-Age: 1000');
		header('Access-Control-Allow-Methods: GET, POST');
		header('Access-Control-Allow-Methods: GET, PUT, POST, DELETE, HEAD');
        header('Access-Control-Allow-Headers: Accept, Content-Type, Content-Length, Accept-Encoding, X-CSRF-Token, Authorization');
        header('Content-Type: application/json');

		date_default_timezone_set('Asia/Manila');

        $this->load->helper(['date', 'form']);
		$this->load->library('Authorization_Token');

        $headers = $this->input->request_headers(); 
        $method  = $this->router->fetch_method();  
        if(!empty($method ) && $method == 'login' || $method == 'email'){

        }else{
            if(!isset($headers['Authorization'])){
                $response = array(
                    'status' => 'Failed',
                    'message' => 'Token not provided.'
                );
    
                echo json_encode($response);

                die;
            }else{
                $decodedToken = $this->authorization_token->validateToken();
                // $userIDFromToken = $decodedToken['data']->user_account_id;
                // echo $userIDFromToken;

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
}