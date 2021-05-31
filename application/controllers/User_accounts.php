<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use chriskacerguis\RestServer\RestController;

class User_accounts extends RestController {

	public function insertUserAccount_post(){
		$payload = json_decode(file_get_contents('php://input'));
		if ($payload != null) {
			$data = array();
			$required_param = 5;
			$where = [
				'UA_USREMAILADDRESS' => $payload->UA_USREMAILADDRESS,
			];
			$checkEmailIfExisting = $this->User_accounts_model->get($where);
			if($checkEmailIfExisting){
					$this->response( [
						'status' => 'ERROR',
						'message' => 'EMAIL ALREADY EXISTING!',
					], 404);
				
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
					if($user){

						$userlogsData = array(
							'UL_UA_ID' => $user['UA_ID'],
							'UL_DESCRIPTION' => "New account created ( $payload->UA_USRNAME )",
							'UL_CREATED_AT' => date('Y-m-d H:i:sa'),
						);
						$userLogs= $this->User_logs_model->create($userlogsData);
						// var_dump ($userLogs);
						$this->response( [
							'status' => 'SUCCESS',
							'message' => 'SUCCESS INSERTING USER ACCOUNTS!',
							'payload' => $user
						], 200);
						
					}else{
						$this->response( [
							'status'=>'ERROR',
							'message' => 'ERROR ON INSERTING USER ACCOUNT!'
						], 404);
					}
				}else{
					$this->response( [
						'status'=>'ERROR',
						'message' => 'PASSWORD DID NOT MATCH!'
					], 404);
				}
			}else{
				$this->response( [
					'status'=>'ERROR',
					'message' => 'ALL FIELDS ARE REQUIRED!'
				], 404);
			}
		} else {
			$this->response( [
				'status'=>'ERROR',
				'message' => 'PLEASE CHECK YOUR DATA!'
			], 404);
		}
		echo json_encode($response);
	}
	public function insertUserAccountDetails_post()
	{
		
		$decodedToken = $this->authorization_token->validateToken();
		$userIDFromToken = $decodedToken['data']->UA_ID;
		$payload = json_decode(file_get_contents('php://input'));
		if ($payload != null) {
			$data = array();
			$required_param = 3;
			$data = array_merge($data, array('UA_ID' => $userIDFromToken));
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
				$data = array_merge($data, array('UAD_CONTACT' => $payload->UAD_CONTACT));
			if($required_param == 0){
				$user= $this->User_account_details_model->create($data);
				if($user){
					$this->response( [
						'status' => 'SUCCESS',
						'message' => 'SUCCESS INSERTING USER ACCOUNTS DETAILS!',
						'payload' => $user
					], 200);
				}else{
					$this->response( [
						'status'=>'ERROR',
						'message' => 'ERROR ON INSERTING USER ACCOUNT DETAILS!'
					], 404);
				}
			}else{
				$this->response( [
					'status'=>'ERROR',
					'message' => 'ALL FIELDS ARE REQUIRED!'
				], 404);
			}
		} else {
			$this->response( [
				'status'=>'ERROR',
				'message' => 'PLEASE CHECK YOUR DATA!'
			], 404);
		}
	}
	public function fetchUserAccountByID_get(){
		$decodedToken = $this->authorization_token->validateToken();
		$userIDFromToken = $decodedToken['data']->UA_ID;

		$join = [
			['user_account_details', 'user_accounts.UA_ID = user_account_details.UA_ID', 'LEFT']
		];
		$where = [
			'user_accounts.UA_ID' => $userIDFromToken,
		];
		$user= $this->User_accounts_model->get($where, null, $join);

		if($user){
			$this->response( [
				'status' => 'SUCCESS',
				'message' => 'SUCCESS FETCHING USER DATA!',
				'payload' => $user
			], 200);
		}else{
			$this->response( [
				'status'=>'ERROR',
				'message'=>'ERROR FETCHING'
			], 404);
		}
	}
	
	public function fetchUserAccountDetailsByID_get()
	{
		$user= $this->User_account_details_model->get($this->get( 'UAD_ID' ));

		if($user){
			$this->response( [
				'status' => 'SUCCESS',
				'message' => 'SUCCESS FETCHING USER DATA!',
				'payload' => $user
			], 200);
		}else{
			$this->response( [
				'status'=>'ERROR',
				'message'=>'ERROR FETCHING'
			], 404);
		}
	}
	public function fetchAllUserAccounts_get(){

		$join = [
			['user_types', 'user_accounts.UA_USER_TYPE_ID = user_types.USER_TYPE_ID', 'LEFT'],
			['user_account_details', 'user_accounts.UA_ID = user_account_details.UA_ID', 'LEFT']
		];
		$useraccount = $this->User_accounts_model->list_all(null, $this->get('limit'), $this->get('offset'), null, $join, $this->get('like'));

		if($useraccount){

			$this->response( [
				'status' => 'SUCCESS',
				'message' => 'SUCCESS FETCHING USER DATA!',
				'payload' => $useraccount,
				'limit' => $this->get('limit')
			], 200 );
		}else{
			
			$this->response( [
				'status'=>'ERROR',
				'message'=>'ERROR FETCHING',
			], 404 );
		}
	}
	
	public function fetchAllUserAccountsDetails_get(){
        
		$useraccount = $this->User_account_details_model->list_all();

		if($useraccount){
			
			$this->response( [
				'status' => 'SUCCESS',
				'message' => 'SUCCESS FETCHING USER DATA!',
				'payload' => $useraccount
			], 200 );
		}else{
			
			$this->response( [
				'status'=>'ERROR',
				'message'=>'ERROR FETCHING',
			], 404 );
		}
	}
	public function logInCredentials_post(){
		$payload = json_decode(file_get_contents('php://input'));
		if(empty($payload->UA_USREMAILADDRESS) or empty($payload->UA_USRPASSWORD)){
			$this->response( [
				'status'=>"ERROR",
				'message'=>'The useremail or password you entered did not match our records. Please double-check and try again.'
			], 404 );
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
					
					$data = array(
						'UL_UA_ID' => $result['UA_ID'],
						'UL_DESCRIPTION' => "Logged in user",
						'UL_CREATED_AT' => date('Y-m-d H:i:sa'),
					);
					$userLogs= $this->User_logs_model->create($data);

					$this->load->library('Authorization_Token');

					$token_data['UA_ID'] = $result['UA_ID'];
					$token_data['UA_USREMAILADDRESS'] = $result['UA_USREMAILADDRESS'];
					$token_data['UA_USRPASSWORD'] = $result['UA_USRPASSWORD'];
					$password_token = $this->authorization_token->generateToken($token_data);
					
						$this->response( [
							'status' => 'SUCCESS',
							'message' => 'SUCCESS FETCHING USER DATA!',
							'payload' => array(
								'role' => $result['USER_TYPE_DESCRIPTION'],
								'token' => $password_token,
								'email' => $result['UA_USREMAILADDRESS'],
							)
						], 200 );

				} else {
					$this->response( [
						'status'=>"ERROR",
						'message'=>'The useremail or password you entered did not match our records. Please double-check and try again.'
					], 404 );
				}

			}else{
				$this->response( [
					'status'=>"ERROR",
					'message'=>'The useremail or password you entered did not match our records. Please double-check and try again.'
				], 404 );
			}
		}

	}
}
