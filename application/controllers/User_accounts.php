<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_accounts extends MY_Controller {
	function __construct() {
        parent::__construct();
       $this->load->helper('form');
        header('Access-Control-Allow-Origin: *');
		header('Access-Control-Allow-Methods: GET, POST');
		header("Access-Control-Allow-Headers: X-Requested-With");
    }
	public function insertUserAccount(){
		$payload = json_decode(file_get_contents('php://input'));
		if ($payload != null) {
			$data = array();
			$required_param = 5;
			$this->db->where('UA_USREMAILADDRESS', $payload->UA_USREMAILADDRESS);
			$checkEmailIfExisting = $this->db->get('user_acounts');
			if($checkEmailIfExisting->num_rows() > 0 ){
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
					// $insert = $this->db->insert('user_acounts', $data);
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
	public function logInCredentials(){
		$payload = json_decode(file_get_contents('php://input'));
		
		if(empty($payload->UA_USREMAILADDRESS) or empty($payload->UA_USRPASSWORD)){
			$response = array(
				'status'	=> 'FAILED',
				'message'	=> 'The useremail or password you entered did not match our records. Please double-check and try again.'
			);
		}else{
			// $testing = $this->encryption->decrypt("676f58c1bff17d6658aa3d84e1fbe2d70a7d553d7f8321defa5cae741583d965ca7a9763ef1b8e748e64f5b7d373904be6f925b7195a60dd35c3280f1a5cfd0egs/l9evO6O59GgU/4kbOYXbFcXvzLJdX0180ZQO0B0Y=");
			// echo $testing;
			$where = [
				'user_accounts.UA_USREMAILADDRESS' => $payload->UA_USREMAILADDRESS,
			];
			$result = $this->User_accounts_model->get($where);
			if($result){
				$response = $result->UA_USRPASSWORD;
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
