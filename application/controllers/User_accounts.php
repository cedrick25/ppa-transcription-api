<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use chriskacerguis\RestServer\RestController;

class User_accounts extends RestController {

	public function insert_post(){
		$payload = json_decode(file_get_contents('php://input'));
		if ($payload != null) {
			$data = array();
			$required_param = 4;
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
			// if(isset($payload->UA_USRNAME) && !empty($payload->UA_USRNAME)){
			// 	$data = array_merge($data, array('UA_USRNAME' => $payload->UA_USRNAME));
			// 	$required_param--;
			// }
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

						$dataDetails = array();
						$dataDetails = array_merge($dataDetails, array('UA_ID' => $user['UA_ID']));
						if(isset($payload->UAD_FNAME) && !empty($payload->UAD_FNAME)){
							$dataDetails = array_merge($dataDetails, array('UAD_FNAME' => $payload->UAD_FNAME));
						}
						if(isset($payload->UAD_MNAME) && !empty($payload->UAD_MNAME)){
							$dataDetails = array_merge($dataDetails, array('UAD_MNAME' => $payload->UAD_MNAME));
						}
						if(isset($payload->UAD_LNAME) && !empty($payload->UAD_LNAME)){
							$dataDetails = array_merge($dataDetails, array('UAD_LNAME' => $payload->UAD_LNAME));
						}
						if(isset($payload->UAD_SNAME) && !empty($payload->UAD_SNAME)){
							$dataDetails = array_merge($dataDetails, array('UAD_SNAME' => $payload->UAD_SNAME));
						}
						$dataDetails = array_merge($dataDetails, array('UAD_CONTACT' => $payload->UAD_CONTACT));
						
						$userDetails = $this->User_account_details_model->create($dataDetails);
						if($userDetails){
							
							$userlogsData = array(
								'UL_UA_ID' => $user['UA_ID'],
								'UL_DESCRIPTION' => "New account created",
								'UL_CREATED_AT' => date('Y-m-d H:i:sa'),
							);
							$userLogs= $this->User_logs_model->create($userlogsData);

							$this->response( [
								'status' => 'SUCCESS',
								'message' => 'SUCCESS INSERTING USER ACCOUNTS!',
								'payload' => $user
							], 200);
						}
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
	public function update_post(){
		$payload = json_decode(file_get_contents('php://input'));
		if ($payload != null) {
			$UA_USREMAILADDRESS  = $payload->UA_USREMAILADDRESS  ?? null;
			// $UA_USRNAME  		 = $payload->UA_USRNAME  		 ?? null;
			$UA_USER_TYPE_ID  	 = $payload->UA_USER_TYPE_ID  	 ?? null;

			$UAD_FNAME    = $payload->UAD_FNAME    ?? null;
			$UAD_MNAME    = $payload->UAD_MNAME    ?? null;
			$UAD_LNAME    = $payload->UAD_LNAME    ?? null;
			$UAD_SNAME    = $payload->UAD_SNAME    ?? null;
			$UAD_CONTACT  = $payload->UAD_CONTACT  ?? null;

            $data = array(
                'UA_USREMAILADDRESS' => $UA_USREMAILADDRESS,
                // 'UA_USRNAME' 		 => $UA_USRNAME,
                'UA_USER_TYPE_ID' 	 => $UA_USER_TYPE_ID,
            );
            $data2 = array(
                'UAD_FNAME' 	 => $UAD_FNAME,
                'UAD_MNAME' 	 => $UAD_MNAME,
                'UAD_LNAME' 	 => $UAD_LNAME,
                'UAD_SNAME' 	 => $UAD_SNAME,
                'UAD_CONTACT' 	 => $UAD_CONTACT,
            );
            $where = [
                'UA_ID' => $payload->UA_ID,
            ];
			$updateUserAccount= $this->User_accounts_model->update($data, $where);

            if($updateUserAccount){
				$updateUserAccountDetails = $this->User_account_details_model->update($data2, $where);
				if($updateUserAccountDetails){
					
					$userLogsGet = $this->Meetings_model->get($where);
					$userlogsData = array(
						'UL_UA_ID' => $payload->UA_ID,
						'UL_DESCRIPTION' => "User updated account details",
						'OLD_VALUES' => '',
						'NEW_VALUES' => '',
						'UL_CREATED_AT' => date('Y-m-d H:i:sa'),
					);
					$userLogs= $this->User_logs_model->create($userlogsData);

					$this->response( [
						'status'  => 'SUCCESS',
						'message' => 'SUCCESS UPDATING DATA!',
					], 200 );
				}else{
					$this->response( [
						'status'  => 'ERROR',
						'message' => 'ERROR ON UPDATING DATA DETAILS!'
					], 404 );
				}
            }else{
                $this->response( [
                    'status'  => 'ERROR',
                    'message' => 'ERROR ON UPDATING DATA ACCOUNT!'
                ], 404 );
            }
        } else {
            $this->response( [
                'status'  => 'ERROR',
				'message' => 'PLEASE CHECK YOUR DATA!'
            ], 404 );
		}
	}
	public function profile_get(){
		$decodedToken = $this->authorization_token->validateToken();
		$userIDFromToken = $decodedToken['data']->UA_ID;
		
		$join = [
			['user_types', 				'user_accounts.UA_USER_TYPE_ID = user_types.USER_TYPE_ID', 	'LEFT'],
			['user_account_details', 	'user_accounts.UA_ID = user_account_details.UA_ID', 'LEFT']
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

	public function get_get(){
		$decodedToken = $this->authorization_token->validateToken();
		$userID = $this->get('UA_ID');
		
		$join  = [
			['user_types', 		     'user_accounts.UA_USER_TYPE_ID = user_types.USER_TYPE_ID', 'LEFT'],
			['user_account_details', 'user_accounts.UA_ID = user_account_details.UA_ID',        'LEFT']
		];
		$where = [
			'user_accounts.UA_ID' => $userID,
		];

		$user = $this->User_accounts_model->get($where, null, $join);

		if ($user) {
			$this->response([
				'status'  => 'SUCCESS',
				'message' => 'SUCCESS FETCHING USER DATA!',
				'payload' => $user
			], 200);
		} else {
			$this->response( [
				'status'  => 'ERROR',
				'message' => 'ERROR FETCHING'
			], 404);
		}
	}

	public function fetchAllUserAccounts_get(){
        $limit      = $this->get('limit')  ?? null;
        $offset     = $this->get('offset') ?? null;
        $like       = $this->get('like')   ?? null;

		$join = [
			['user_types', 				'user_accounts.UA_USER_TYPE_ID = user_types.USER_TYPE_ID', 	'LEFT'],
			['user_account_details', 	'user_accounts.UA_ID = user_account_details.UA_ID', 		'LEFT']
		];
		$params = [
            'like'     => [
                ['user_accounts.UA_USREMAILADDRESS', $like],
                ['user_account_details.UAD_FNAME', $like, null, 'or'],
                ['user_account_details.UAD_LNAME', $like, null, 'or'],
                ['user_types.USER_TYPE_DESCRIPTION', $like, null, 'or'],
            ],
            'group_by' => 'user_accounts.UA_ID',
        ];
		
		$useraccount = $this->User_accounts_model->list_all(null, $limit, $offset, null, $join, $params);
		$total = $this->User_accounts_model->list_all(null, null, null, null, null, $params = ['return_count' => true]);
        $totalPages = $limit ? ceil($total / $limit) : 1;

		if($useraccount){
			$this->response( [
                'status'     =>     'SUCCESS',
                'message'    =>     'SUCCESS FETCHING DATA!',
                'payload'    =>     $useraccount,
                'limit'      =>     $limit,
                'offset'     =>     $offset,
                'like'       =>     $like,
                'total'      =>     $total,
                'totalPages' =>     $totalPages
            ], 200 );
		}else{
			
			$this->response( [
				'status'	=>	'ERROR',
				'message'	=>	'ERROR FETCHING',
			], 404 );
		}
	}
	
	public function login_post(){
		$payload = json_decode(file_get_contents('php://input'));
		if(empty($payload->UA_USREMAILADDRESS) or empty($payload->UA_USRPASSWORD)){
			$this->response( [
				'status'	=>	"ERROR",
				'message'	=>	'The useremail or password you entered did not match our records. Please double-check and try again.'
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
						'UL_UA_ID' 			=> 	$result['UA_ID'],
						'UL_DESCRIPTION' 	=> 	"Logged in user",
						'UL_CREATED_AT' 	=> 	date('Y-m-d H:i:sa'),
					);
					$userLogs= $this->User_logs_model->create($data);

					$this->load->library('Authorization_Token');

					$token_data['UA_ID'] 				= $result['UA_ID'];
					$token_data['UA_USREMAILADDRESS'] 	= $result['UA_USREMAILADDRESS'];
					$token_data['UA_USRPASSWORD'] 		= $result['UA_USRPASSWORD'];
					$token_data['UA_USER_TYPE_ID'] 		= $result['UA_USER_TYPE_ID'];
					$password_token = $this->authorization_token->generateToken($token_data);
					
						$this->response( [
							'status' 	=> 'SUCCESS',
							'message' 	=> 'SUCCESS FETCHING USER DATA!',
							'payload' 	=> array(
								'role' 	=> $result['USER_TYPE_DESCRIPTION'],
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
