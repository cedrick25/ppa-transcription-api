<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use chriskacerguis\RestServer\RestController;

class User_accounts extends RestController {

	public function insert_post()
    {
		$payload = json_decode(file_get_contents('php://input'));
		if ($payload != null) {
			$data = array();
			$required_param = 6;
			$where = [
				'email_address' => $payload->email_address,
			];
			$checkEmailIfExisting = $this->User_accounts_model->get($where);
			if($checkEmailIfExisting){
					$this->response( [
						'status' => 'Erorr',
						'message' => 'Email already existing!',
					], 404);
				
				exit();
			}
			if(isset($payload->email_address) && !empty($payload->email_address)){
				$data = array_merge($data, array('email_address' => $payload->email_address));
				$required_param--;
			}
			if(isset($payload->user_type_id) && !empty($payload->user_type_id)){
				$data = array_merge($data, array('user_type_id' => $payload->user_type_id));
				$required_param--;
			}
			if(isset($payload->field_office_id) && !empty($payload->field_office_id)){
				$data = array_merge($data, array('field_office_id' => $payload->field_office_id));
				$required_param--;
			}
			if(isset($payload->position_id) && !empty($payload->position_id)){
				$data = array_merge($data, array('position_id' => $payload->position_id));
				$required_param--;
			}
			if(isset($payload->password) && !empty($payload->password)){
				$password = $payload->password;
				$required_param--;
			}
			if(isset($payload->password_confirmation) && !empty($payload->password_confirmation)){
				$retype_password = $payload->password_confirmation;
				$required_param--;
			}
			if($required_param == 0){
				if($password == $retype_password){
					$data = array_merge($data, array('password' => $this->encryption->encrypt($payload->password)));
					$user= $this->User_accounts_model->create($data);
					if($user){

						$dataDetails = array();
						$dataDetails = array_merge($dataDetails, array('user_account_id' => $user['user_account_id']));
						if(isset($payload->first_name) && !empty($payload->first_name)){
							$dataDetails = array_merge($dataDetails, array('first_name' => $payload->first_name));
						}
						if(isset($payload->middle_name) && !empty($payload->middle_name)){
							$dataDetails = array_merge($dataDetails, array('middle_name' => $payload->middle_name));
						}
						if(isset($payload->last_name) && !empty($payload->last_name)){
							$dataDetails = array_merge($dataDetails, array('last_name' => $payload->last_name));
						}
						if(isset($payload->suffix) && !empty($payload->suffix)){
							$dataDetails = array_merge($dataDetails, array('suffix' => $payload->suffix));
						}
						$dataDetails = array_merge($dataDetails, array('contact_number' => $payload->contact_number));
						
						$userDetails = $this->User_details_model->create($dataDetails);
						if($userDetails){
							
							$userlogsData = array(
								'user_account_id' => $user['user_account_id'],
								'user_log_description' => "New account created",
								'created_at' => date('Y-m-d H:i:sa'),
							);
							$userLogs= $this->User_logs_model->create($userlogsData);

							$this->response( [
								'status' => 'Success',
								'message' => 'Success inserting user account!',
								'payload' => $user
							], 200);
						}
					}else{
						$this->response( [
							'status'=>'Error',
							'message' => 'Error on inserting user account!'
						], 404);
					}
				}else{
					$this->response( [
						'status'=>'Error',
						'message' => 'Password did not match!'
					], 404);
				}
			}else{
				$this->response( [
					'status'=>'Error',
					'message' => 'All fields are required!'
				], 404);
			}
		} else {
			$this->response( [
				'status'=>'Error',
				'message' => 'Please check your data!'
			], 404);
		}
		echo json_encode($response);
	}

	public function update_post(){
		$payload = json_decode(file_get_contents('php://input'));
		if ($payload != null) {
			$email_address   = 	$payload->email_address   ?? null;
			$user_type_id  	 = 	$payload->user_type_id    ?? null;
			$field_office_id = 	$payload->field_office_id ?? null;
			$position_id  	 = 	$payload->position_id  	  ?? null;

			$first_name      = 	$payload->first_name      ?? null;
			$middle_name     = 	$payload->middle_name     ?? null;
			$last_name     	 = 	$payload->last_name    	  ?? null;
			$suffix    		 = 	$payload->suffix    	  ?? null;
			$contact_number  = 	$payload->contact_number  ?? null;

            $data = array(
                'email_address' 	=>  $email_address,
				'user_type_id' 	 	=>  $user_type_id,
                'field_office_id' 	=>  $field_office_id,
                'position_id' 	 	=>  $position_id,
            );
            $data2 = array(
                'first_name' 	 	=>  $first_name,
                'middle_name' 	 	=>  $middle_name,
                'last_name' 	 	=>  $last_name,
				'contact_number' 	=>  $contact_number,
            );
            $where = [
                'user_account_id' => $payload->user_account_id,
            ];
			$updateUserAccount= $this->User_accounts_model->update($data, $where);
			$updateUserAccountDetails = $this->User_details_model->update($data2, $where);
			if($updateUserAccount || $updateUserAccountDetails){
				
				$userLogsGet = $this->Meetings_model->get($where);
				$userlogsData = array(
					'user_account_id' => $payload->user_account_id,
					'user_log_description' => "User updated account details",
					'old_values' => '',
					'new_values' => '',
					'created_at' => date('Y-m-d H:i:sa'),
				);
				$userLogs= $this->User_logs_model->create($userlogsData);

				$this->response( [
					'status'  => 'Success',
					'message' => 'Success updating data!',
				], 200 );
			}else{
				$this->response( [
					'status'  => 'Error',
					'message' => 'Error on updating data account!',
				], 404 );
			}
		
        } else {
            $this->response( [
                'status'  => 'Error',
				'message' => 'Please check your data!',
            ], 404 );
		}
	}

	public function profile_get(){
		$decodedToken = $this->authorization_token->validateToken();
		$userIDFromToken = $decodedToken['data']->user_account_id;
		
		$join = [
			['user_types', 	  'user_accounts.user_type_id = user_types.user_type_id', 	'LEFT'],
			['user_details',  'user_accounts.user_account_id = user_details.user_account_id', 'LEFT'],
			['field_office',  'user_accounts.field_office_id = field_office.ID', 'LEFT'],
			['position',      'user_accounts.position_id     = position.position_id', 'LEFT'],
			// ['system_codes', 'field_office.ID = system_codes.ID', 'LEFT'],
		];
		$where = [
			'user_accounts.user_account_id' => $userIDFromToken,
		];
		$user= $this->User_accounts_model->get($where, null, $join);

		if($user){
			$this->response( [
				'status' => 'Success',
				'message' => 'Success fetching user data!',
				'payload' => $user
			], 200);
		}else{
			$this->response( [
				'status'=>'Error',
				'message'=>'Error fetching'
			], 404);
		}
	}
	public function updateProfile_post(){
		$payload = json_decode(file_get_contents('php://input'));
		$decodedToken = $this->authorization_token->validateToken();
		$userID = $decodedToken['data']->user_account_id;

		if ($payload != null) {
			$email_address   = $payload->email_address   ?? null;
			$user_type_id  	 = $payload->user_type_id  	 ?? null;
			$field_office_id = $payload->field_office_id ?? null;
			$position_id  	 = $payload->position_id  	 ?? null;

			$first_name      = $payload->first_name    	 ?? null;
			$middle_name     = $payload->middle_name     ?? null;
			$last_name     	 = $payload->last_name    	 ?? null;
			$suffix    		 = $payload->suffix    		 ?? null;
			$contact_number  = $payload->contact_number  ?? null;

            $data = array(
                'email_address' 	=> $email_address,
				'user_type_id' 	 	=> $user_type_id,
                'field_office_id' 	=> $field_office_id,
                'position_id' 	 	=> $position_id,
            );
            $data2 = array(
                'first_name' 	 	=> $first_name,
                'middle_name' 	 	=> $middle_name,
                'last_name' 	 	=> $last_name,
				'contact_number' 	=> $contact_number,
            );
            $where = [
                'user_account_id' => $userID,
            ];
			$updateUserAccount= $this->User_accounts_model->update($data, $where);
			$updateUserAccountDetails = $this->User_details_model->update($data2, $where);
			if($updateUserAccount || $updateUserAccountDetails){
				
				$userLogsGet = $this->Meetings_model->get($where);
				$userlogsData = array(
					'user_account_id' => $userID,
					'user_log_description' => "User updated profile",
					'old_values' => '',
					'new_values' => '',
					'created_at' => date('Y-m-d H:i:sa'),
				);
				$userLogs= $this->User_logs_model->create($userlogsData);

				$this->response( [
					'status'  => 'Success',
					'message' => 'Success updating data!',
				], 200 );
			}else{
				$this->response( [
					'status'  => 'Error',
					'message' => 'Error on updating data account!',
				], 404 );
			}
		
        } else {
            $this->response( [
                'status'  => 'Error',
				'message' => 'Please check your data!',
            ], 404 );
		}
	}

    public function get_get() {
        $userId = $this->get('user_account_id');

        if (isset($userId)) {
            $this->getByID($userId);
        } else {
            $this->getAll();
        }
	}

	public function getByID($userId) {
		$userId = $this->get('user_account_id');
		
		$join  = [
			['user_types',   'user_accounts.user_type_id    = user_types.user_type_id',         'LEFT'],
			['user_details', 'user_accounts.user_account_id = user_details.user_account_id', 'LEFT'],
			['field_office', 'user_accounts.field_office_id = field_office.ID', 'LEFT'],
			['position',     'user_accounts.position_id     = position.position_id', 'LEFT'],
		];

		$where = [
			'user_accounts.user_account_id' => $userId,
			'user_accounts.deleted_at'      => null,
		];

		$user = $this->User_accounts_model->get($where, null, $join);

		if ($user) {
			$this->response([
				'status'  => 'Success',
				'message' => 'Success fetching user data!',
				'payload' => $user
			], 200);
		} else {
			$this->response([
				'status'  => 'Error',
				'message' => 'Error fetching'
			], 404);
		}
	}

	public function getAll() {
        $limit   = $this->get('limit')   ?? null;
        $offset  = $this->get('offset')  ?? null;
        $like    = $this->get('like')    ?? null;
        $exclude = $this->get('exclude') ?? null;

        $where = [
            'user_accounts.deleted_at' => null,
        ];

		$join = [
			['user_types', 	 'user_accounts.user_type_id = user_types.user_type_id', 	     'LEFT'],
			['user_details', 'user_accounts.user_account_id = user_details.user_account_id', 'LEFT'],
			['field_office', 'user_accounts.field_office_id = field_office.ID', 'LEFT'],
			['position',     'user_accounts.position_id     = position.position_id', 'LEFT'],
		];

		$params = [
            'like'     => [
                ['user_accounts.email_address', $like],
                ['user_details.first_name', $like, null, 'or'],
                ['user_details.last_name', $like, null, 'or'],
                ['user_types.user_type_description', $like, null, 'or'],
                ['field_office.NAME', $like, null, 'or'],
                ['position.position_name', $like, null, 'or'],
            ],
            'group_by' => 'user_accounts.user_account_id',
            'select'   => '
                user_accounts.user_account_id,
                user_details.first_name,
                user_details.last_name,
                user_accounts.email_address,
                user_types.user_type_description,
                field_office.NAME AS office_name,
                position.position_name,
                user_details.created_at,
            ',
        ];

        if ($exclude) {
            $token  = $this->authorization_token->validateToken();
            $userId = $token['data']->user_account_id;
            $where['user_accounts.user_account_id !='] = $userId;
        }
		
		$users      = $this->User_accounts_model->list_all($where, $limit, $offset, null, $join, $params);
		$total      = $this->User_accounts_model->list_all($where, null, null, null, null, $params = ['return_count' => true]);
        $totalPages = $limit ? ceil($total / $limit) : 1;

		if($users){
			$this->response([
                'status'     => 'Success',
                'message'    => 'Success fetching data!',
                'payload'    => $users,
                'limit'      => $limit,
                'offset'     => $offset,
                'like'       => $like,
                'total'      => $total,
                'totalPages' => $totalPages
            ], 200);
		}else{
			
			$this->response([
				'status'  => 'Error',
				'message' => 'Error fetching',
			], 404);
		}
	}
	
	public function login_post(){
		$payload = json_decode(file_get_contents('php://input'));
		if(empty($payload->email_address) or empty($payload->password)){
			$this->response([
				'status'  => 'ERROR',
				'message' => 'The email or password you entered did not match our records. Please double-check and try again.'
			], 404);
		}else{
			$join = [
				['user_types',   'user_accounts.user_type_id = user_types.user_type_id',         'LEFT'],
				['user_details', 'user_accounts.user_account_id = user_details.user_account_id', 'LEFT'],
			];
			$where = [
				'user_accounts.email_address' => $payload->email_address,
			];
			$result = $this->User_accounts_model->get($where, null,$join);
			if($result){
				$userpass = $this->encryption->decrypt($result['password']);
				if ($userpass == $payload->password) {
					
					$data = array(
						'user_account_id' 	   => $result['user_account_id'],
						'user_log_description' => 'Logged in user',
						'created_at' 	       => date('Y-m-d H:i:sa'),
					);
					$userLogs= $this->User_logs_model->create($data);

					$this->load->library('Authorization_Token');

					$token_data['user_account_id'] = $result['user_account_id'];
					$token_data['email_address']   = $result['email_address'];
					$token_data['password'] 	   = $result['password'];
					$token_data['user_type_id']    = $result['user_type_id'];
					$token_data['first_name'] 	   = $result['first_name'];
					$token_data['last_name'] 	   = $result['last_name'];

					$password_token = $this->authorization_token->generateToken($token_data);
					
						$this->response([
							'status'  => 'Success',
							'message' => 'Success fetching user data!',
							'payload' => [
								'role' 	=> $result['user_type_description'],
								'token' => $password_token,
								'email' => $result['email_address'],
                            ]
						], 200);

				} else {
					$this->response( [
						'status'  => 'Error',
						'message' => 'The email or password you entered did not match our records. Please double-check and try again.'
					], 404 );
				}

			}else{
				$this->response( [
					'status'  => 'Error',
					'message' => 'The email or password you entered did not match our records. Please double-check and try again.'
				], 404 );
			}
		}
	}
    public function updatePass_post(){
		$payload = json_decode(file_get_contents('php://input'));
		$decodedToken = $this->authorization_token->validateToken();
		$userID = $decodedToken['data']->user_account_id;
		if ($payload != null) {
            $result = $this->User_accounts_model->get($userID);
			$userpass = $this->encryption->decrypt($result['password']);
			if ($payload->old_password == $userpass) {
				if ($payload->new_password == $payload->new_password_confirmation) {
					$data = array(
						"password" => $this->encryption->encrypt($payload->new_password),
					);
					$pass = $this->User_accounts_model->update($data, $userID);
					if ($pass) {
						$this->response([
							'status'  => 'Success',
							'message' => 'Success updating password!',
						], 200);
					}
				} else {
					$this->response( [
						'status'  => 'Error',
						'message' => 'The new password is not match. Please double-check and try again.'
					], 404 );
				}

			} else {
				$this->response( [
					'status'  => 'Error',
					'message' => 'The current password you entered did not match our records. Please double-check and try again.'
				], 404 );
			}
		}
    }
    public function updateUserPass_post(){
		$payload = json_decode(file_get_contents('php://input'));
        $id   = $this->get('id')   ?? null;
		if ($payload != null) {
			if ($payload->new_password == $payload->new_password_confirmation) {
				$data = array(
					"password" => $this->encryption->encrypt($payload->new_password),
				);
				$pass = $this->User_accounts_model->update($data, $id);
				if ($pass) {
					$this->response([
						'status'  => 'Success',
						'message' => 'Success updating password!',
					], 200);
				}
			} else {
				$this->response( [
					'status'  => 'Error',
					'message' => 'The new password is not match. Please double-check and try again.'
				], 404 );
			}
		}
    }
}
