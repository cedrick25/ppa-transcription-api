<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_accounts extends MY_Controller {

	function __construct() {
        parent::__construct();
       	$this->load->helper('form');
        header('Access-Control-Allow-Origin: *');
		header('Access-Control-Allow-Methods: GET, POST');
		header("Access-Control-Allow-Headers: X-Requested-With");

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
	public function insertUserAccount(){
		$payload = json_decode(file_get_contents('php://input'));
		if ($payload != null) {
			$data = array();
			$required_param = 5;
			$where = [
				'UA_USREMAILADDRESS' => $payload->UA_USREMAILADDRESS,
			];
			$checkEmailIfExisting = $this->User_accounts_model->get($where);
			if($checkEmailIfExisting){
				$response = array(
					'status' => 'ERROR',
					'message' => 'EMAIL ALREADY EXISTING!'
				);
				echo json_encode($response);
				exit();
			}
			if(isset($payload->UA_USREMAILADDRESS) && !empty($payload->UA_USREMAILADDRESS)){
				$data = array_merge($data, array('UA_USREMAILADDRESS' => $payload->UA_USREMAILADDRESS));
				$required_param--;
			}
			if(isset($payload->UA_USRNAME) && !empty($payload->UA_USRNAME)){
				$data = array_merge($data, array('UA_USRNAME' => $payload->UA_USRNAME));
				$required_param--;
			}
			if(isset($payload->UA_USER_TYPE_ID) && !empty($payload->UA_USER_TYPE_ID)){
				$data = array_merge($data, array('UA_USER_TYPE_ID' => $payload->UA_USER_TYPE_ID));
				$required_param--;
			}
			if(isset($payload->UA_USRPASSWORD) && !empty($payload->UA_USRPASSWORD)){
				$password = $payload->UA_USRPASSWORD;
				$required_param--;
			}
			if(isset($payload->UA_REPASSWORD) && !empty($payload->UA_REPASSWORD)){
				$retype_password = $payload->UA_REPASSWORD;
				$required_param--;
			}
			if($required_param == 0){
				if($password == $retype_password){
					$data = array_merge($data, array('UA_USRPASSWORD' => $this->encryption->encrypt($payload->UA_USRPASSWORD)));
					$user= $this->User_accounts_model->create($data);
					// $insert = $this->db->insert('user_accounts', $data);
					if($user){
						$response = array(
							'status' => 'SUCCESS',
							'message' => 'SUCCESS INSERTING USER ACCOUNTS!',
							// 'payload' => $this->db->insert_id()
							'payload' => $user
						);
					}else{
						$response = array(
							'status' => 'ERROR',
							'message' => 'ERROR ON INSERTING USER ACCOUNT!'
						);
					}
				}else{
					$response = array(
						'status' => 'ERROR',
						'message' => 'PASSWORD DID NOT MATCH!'
					);
				}
			}else{
				$response = array(
					'status' => 'ERROR',
					'message' => 'ALL FIELDS ARE REQUIRED!'
				);
			}
		} else {
			$response = array(
				'status' => 'ERROR',
				'message' => 'PLEASE CHECK YOUR DATA!'
			);
		}
		echo json_encode($response);
	}
	public function insertUserAccountDetails()
	{
		$payload = json_decode(file_get_contents('php://input'));
		if ($payload != null) {
			$data = array();
			$required_param = 4;
			if(isset($payload->UA_ID) && !empty($payload->UA_ID)){
				$data = array_merge($data, array('UA_ID' => $payload->UA_ID));
				$required_param--;
			}
			if(isset($payload->UAD_FNAME) && !empty($payload->UAD_FNAME)){
				$data = array_merge($data, array('UAD_FNAME' => $payload->UAD_FNAME));
				$required_param--;
			}
			if(isset($payload->UAD_MNAME) && !empty($payload->UAD_MNAME)){
				$data = array_merge($data, array('UAD_MNAME' => $payload->UAD_MNAME));
				$required_param--;
			}
			if(isset($payload->UAD_LNAME) && !empty($payload->UAD_LNAME)){
				$data = array_merge($data, array('UAD_LNAME' => $payload->UAD_LNAME));
				$required_param--;
			}
			if(isset($payload->UAD_SNAME) && !empty($payload->UAD_SNAME)){
				$data = array_merge($data, array('UAD_SNAME' => $payload->UAD_SNAME));
			}
			if($required_param == 0){
				$user= $this->User_account_details_model->create($data);
				if($user){
					$response = array(
						'status' => 'SUCCESS',
						'message' => 'SUCCESS INSERTING USER ACCOUNTS!',
						// 'payload' => $this->db->insert_id()
						'payload' => $user
					);
				}else{
					$response = array(
						'status' => 'ERROR',
						'message' => 'ERROR ON INSERTING USER ACCOUNT!'
					);
				}
			}else{
				$response = array(
					'status' => 'ERROR',
					'message' => 'ALL FIELDS ARE REQUIRED!'
				);
			}
		} else {
			$response = array(
				'status' => 'ERROR',
				'message' => 'PLEASE CHECK YOUR DATA!'
			);
		}
		echo json_encode($response);
	}
	public function fetchUserAccountByID(){
		$payload = json_decode(file_get_contents('php://input'));

		if ($payload != null) {
			
			$user= $this->User_accounts_model->get($payload->UA_ID);

			if($user){
				$response = array(
					'status' => 'SUCCESS',
					'message' => 'SUCCESS FETCHING USER DATA!',
					'payload' => $user
				);
			}else{
				$response = array(
					'status'=>'ERROR',
					'message'=>'ERROR FETCHING'
				);
			}
		} else {
			$response = array(
				'status' => 'ERROR',
				'message' => 'PLEASE CHECK YOUR DATA!'
			);
		}
		echo json_encode($response);
	}
	
	public function fetchUserAccountDetailsByID()
	{
		$payload = json_decode(file_get_contents('php://input'));
		
		if($payload != null){
			$user= $this->User_account_details_model->get($payload->UAD_ID);

			if($user){
				$response = array(
					'status' => 'SUCCESS',
					'message' => 'SUCCESS FETCHING USER DATA!',
					'payload' => $user
				);
			}else{
				$response = array(
					'status'=>'ERROR',
					'message'=>'ERROR FETCHING'
				);
			}
		}else{
			$response = array(
				'status'=>'ERROR',
				'message' => 'PLEASE CHECK YOUR DATA!'
			);
		}
		echo json_encode($response);
	}
	public function fetchAllUserAccounts(){
        
		$join = [
			['user_types', 'user_accounts.UA_USER_TYPE_ID = user_types.USER_TYPE_ID', 'LEFT']
		];
		$useraccount = $this->User_accounts_model->list_all(null, null, null, null, $join, null);

		if($useraccount){
			$response = array(
				'status' => 'SUCCESS',
				'message' => 'SUCCESS FETCHING USER DATA!',
				'payload' => $useraccount
			);
		}else{
			$response = array(
				'status'=>'ERROR',
				'message'=>'ERROR FETCHING'
			);
		}
		echo json_encode($response);
	}
	
	public function fetchAllUserAccountsDetails(){
		$payload = json_decode(file_get_contents('php://input'));
        
		$useraccount = $this->User_account_details_model->list_all();

		if($useraccount){
			$response = array(
				'status' => 'SUCCESS',
				'message' => 'SUCCESS FETCHING USER DATA!',
				'payload' => $useraccount
			);
		}else{
			$response = array(
				'status'=>'ERROR',
				'message'=>'ERROR FETCHING'
			);
		}
		echo json_encode($response);
	}
	public function logInCredentials(){
		$payload = json_decode(file_get_contents('php://input'));
		
		if(empty($payload->UA_USREMAILADDRESS) or empty($payload->UA_USRPASSWORD)){
			$response = array(
				'status'	=> 'FAILED',
				'message'	=> 'The useremail or password you entered did not match our records. Please double-check and try again.'
			);
		}else{
			$join = [
				['user_types', 'user_accounts.UA_USER_TYPE_ID = user_types.USER_TYPE_ID', 'LEFT']
			];
			$where = [
				'user_accounts.UA_USREMAILADDRESS' => $payload->UA_USREMAILADDRESS,
			];
			$result = $this->User_accounts_model->get($where, null,$join);
			if($result){
				$userpass = $this->encryption->decrypt($result['UA_USRPASSWORD']);
				if ($userpass == $payload->UA_USRPASSWORD) {
					$this->load->library('Authorization_Token');

					$token_data['UA_USRPASSWORD'] = $result['UA_USRPASSWORD'];
					$password_token = $this->authorization_token->generateToken($token_data);

						$response = array(
							'status' => 'SUCCESS',
							'message' => 'SUCCESS FETCHING USER DATA!',
							'payload' => array(
								'role' => $result['USER_TYPE_DESCRIPTION'],
								'token' => $password_token,
								'email' => $result['UA_USREMAILADDRESS'],
							)
						);
				} else {
					$response = array(
						'status'=>'ERROR',
						'message'=>'The useremail or password you entered did not match our records. Please double-check and try again.'
					);
				}

			}else{
				$response = array(
					'status'=>'ERROR',
					'message'=>'The useremail or password you entered did not match our records. Please double-check and try again.'
				);
			}

				// $where = [
				// 	'user_accounts.UA_USRPASSWORD' => $payload->UA_USRPASSWORD,
				// ];

				// echo $payload->UA_USREMAILADDRESS;
				// echo $payload->UA_USRPASSWORD;
				// $useraccount = $this->User_accounts_model->get($where);

				// if($useraccount){
				// 	$response = array(
				// 		'status' => 'SUCCESS',
				// 		'message' => 'SUCCESS FETCHING USER DATA!',
				// 		'payload' => $useraccount
				// 	);
				// }else{
				// 	$response = array(
				// 		'status'=>'ERROR',
				// 		'message'=>'ERROR FETCHING'
				// 	);
				// }
		}
		echo json_encode($response);

	}


	// public function upsertUserAccounts(){
	// 	$payload = json_decode(file_get_contents('php://input'));
	// 	echo $this->User_accounts_model->upsertUserAccounts($payload);
	// }
	// public function upsertUserAccountsDetails(){
	// 	$payload = json_decode(file_get_contents('php://input'));
	// 	echo $this->User_accounts_model->upsertUserAccountsDetails($payload);
	// }
	// public function forgotPassword(){
	// 	$payload = json_decode(file_get_contents('php://input'));
	// 	echo $this->User_accounts_model->forgotPassword($payload);
	// }

}
