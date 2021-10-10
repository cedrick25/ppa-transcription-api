<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use chriskacerguis\RestServer\RestController;

class User_accounts extends RestController {

	public function insert_post()
    {
		$payload = json_decode(file_get_contents('php://input'));
		if ($payload != null) {

			$data   = (array) $payload;
			// $unified = $this->Unified_model->get_user($data['email_address']);
			// if ($unified['status'] == "ERROR") {
			// 	$unifiedData = array(
			// 		'USER_FNAME' 	 => $data['first_name'],
			// 		'USER_MNAME' 	 => $data['middle_name'],
			// 		'USER_LNAME' 	 => $data['last_name'],
			// 		'USER_CONTACT' 	 => $data['contact_number'],
			// 		'USER_EMAIL'     => $data['email_address'],
			// 		'USER_PASS' 	 => md5($data['password']),
			// 		'FIELD_OFFICE_ID'=> $data['field_office_id'],
			// 		'CREATED_DATE'   => date("Y-m-d H:i:s"),
			// 	);
			// 	$this->Unified_model->create_user_accounts($unifiedData);
			// }
			
			$config = [
				[
					'field' => 'first_name',
					'label' => 'First Name',
					'rules' => 'trim|required|min_length[2]',
				],
				[
					'field' => 'middle_name',
					'label' => 'Middle Name',
					'rules' => 'trim',
				],
				[
					'field' => 'last_name',
					'label' => 'Last Name',
					'rules' => 'trim|required|min_length[2]',
				],
				[
					'field' => 'contact_number',
					'label' => 'Contact Number',
					'rules' => 'trim|numeric',
				],
				[
					'field' => 'user_type_id',
					'label' => 'User Type',
					'rules' => 'trim|required|numeric',
				],
				[
					'field' => 'email_address',
					'label' => 'Email address',
					'rules' => 'required',
				],
				[
					'field' => 'field_office_id',
					'label' => 'Office',
					'rules' => 'trim|required|numeric',
				],
				[
					'field' => 'position_id',
					'label' => 'Position',
					'rules' => 'trim|required|numeric',
				],
				[
					'field' => 'password',
					'label' => 'Password',
					'rules' => 'trim',
				],
			];
			
			$where = [
				'email_address' => $data['email_address'],
			];
			$checkEmailIfExisting = $this->User_accounts_model->get($where);
			if($checkEmailIfExisting){
					$this->response( [
						'status' => 'Erorr',
						'message' => 'Email already exist!',
					], 404);
				
				exit();
			}
			if (isset($data['password'])) {
				$config[] = [
					'field' => 'password_confirmation',
					'label' => 'Password Confirmation',
					'rules' => 'trim|matches[password]',
				];
			}
			
			$this->form_validation->set_data($data);
			$this->form_validation->set_rules($config);
			
			if (!$this->form_validation->run()) $this->response([
				'status'  => 'ERROR',
				'message' => validation_errors(),
				'errors'  => $this->form_validation->error_array()
			], 400);
			
			$uaData = [
				'email_address'   => $data['email_address'],
				'user_type_id' 	  => $data['user_type_id'],
				'field_office_id' => $data['field_office_id'],
				'position_id' 	  => $data['position_id'],
			];
			
			if (isset($data['password'])) {
				$uaData['password'] = $this->encryption->encrypt($data['password']);
			}
			$user= $this->User_accounts_model->create($uaData);
			
			$udData = [
				'user_account_id'=> $user['user_account_id'],
				'first_name' 	 => $data['first_name'],
				'middle_name' 	 => $data['middle_name'],
				'last_name' 	 => $data['last_name'],
				'contact_number' => $data['contact_number'],
			];
			$userDetails = $this->User_details_model->create($udData);
			if($user || $userDetails){
				$userlogsData = array(
					'user_account_id' => $user['user_account_id'],
					'user_log_description' => "New account created",
					'created_at' => date('Y-m-d H:i:sa'),
				);
				$userLogs= $this->User_logs_model->create($userlogsData);
				$this->response( [
					'status' => 'Success',
					'message' => 'Success inserting user account!',
				], 200);
			}
		} else {
			$this->response([
				'status'  => 'Error',
				'message' => 'Please check your data!',
			], 400);
		}
	}

	public function update_post()
    {
		$payload = json_decode(file_get_contents('php://input'));

		if ($payload != null) {

            $data   = (array) $payload;
            $config = [
                [
                    'field' => 'user_account_id',
                    'label' => 'User Account ID',
                    'rules' => 'trim|required|numeric',
                ],
                [
                    'field' => 'first_name',
                    'label' => 'First Name',
                    'rules' => 'trim|required|min_length[2]',
                ],
                [
                    'field' => 'middle_name',
                    'label' => 'Middle Name',
                    'rules' => 'trim',
                ],
                [
                    'field' => 'last_name',
                    'label' => 'Last Name',
                    'rules' => 'trim|required|min_length[2]',
                ],
                [
                    'field' => 'contact_number',
                    'label' => 'Contact Number',
                    'rules' => 'trim|numeric',
                ],
                [
                    'field' => 'user_type_id',
                    'label' => 'User Type ID',
                    'rules' => 'trim|required|numeric',
                ],
                [
                    'field' => 'user_type_id',
                    'label' => 'User Type',
                    'rules' => 'trim|required|numeric',
                ],
                [
                    'field' => 'field_office_id',
                    'label' => 'Office',
                    'rules' => 'trim|required|numeric',
                ],
                [
                    'field' => 'position_id',
                    'label' => 'Position',
                    'rules' => 'trim|required|numeric',
                ],
                [
                    'field' => 'password',
                    'label' => 'Password',
                    'rules' => 'trim',
                ],
            ];

            if (isset($data['password'])) {
                $config[] = [
                    'field' => 'password_confirmation',
                    'label' => 'Password Confirmation',
                    'rules' => 'trim|matches[password]',
                ];
            }
			
            $this->form_validation->set_data($data);
            $this->form_validation->set_rules($config);

            if (!$this->form_validation->run()) $this->response([
                'status'  => 'ERROR',
                'message' => validation_errors(),
                'errors'  => $this->form_validation->error_array()
            ], 400);

			$token  = $this->authorization_token->validateToken();
            $userID = $token['data']->user_account_id;

            $uaData = [
                'email_address'   => $data['email_address'],
				'user_type_id' 	  => $data['user_type_id'],
                'field_office_id' => $data['field_office_id'],
                'position_id' 	  => $data['position_id'],
            ];

            if (isset($data['password'])) {
                $uaData['password'] = $this->encryption->encrypt($data['password']);
            }

			$updateAccount = $this->User_accounts_model->update($uaData, $data['user_account_id']);
            
            $udData = [
                'first_name' 	 => $data['first_name'],
                'middle_name' 	 => $data['middle_name'],
                'last_name' 	 => $data['last_name'],
				'contact_number' => $data['contact_number'],
            ];
			$updateDetails = $this->User_details_model->update($udData, ['user_account_id' => $data['user_account_id']]);

			if ($updateAccount || $updateDetails) {
                $join  = [
                    ['user_details', 'user_accounts.user_account_id = user_details.user_account_id', 'LEFT']
                ];
				$user = $this->User_accounts_model->get(['user_accounts.user_account_id' => $data['user_account_id']], null, $join);
				// $unified = $this->Unified_model->get_user($user['email_address']);
				// if ($unified['status'] == "SUCCESS") {
				// 	$unified_user_id = $unified['payload']->USER_ID;
				// 	$unifiedData = array(
				// 		'USER_FNAME' 	 => $data['first_name'],
				// 		'USER_MNAME' 	 => $data['middle_name'],
				// 		'USER_LNAME' 	 => $data['last_name'],
				// 		'USER_CONTACT' 	 => $data['contact_number'],
				// 		'USER_EMAIL'     => $data['email_address'],
				// 		'USER_PASS' 	 => md5($data['password']),
				// 		'FIELD_OFFICE_ID'=> $data['field_office_id'],
				// 	);
				// 	$this->Unified_model->update_user($unifiedData, $unified_user_id);
				// }
				$userlogsData = array(
					'user_account_id'      => $userID,
					'user_log_description' => 'User updated account details',
					'old_values'           => json_encode($user),
					'new_values'           => json_encode($data),
				);
				$userLogs= $this->User_logs_model->create($userlogsData);

				$this->response([
					'status'  => 'Success',
					'message' => 'Success updating data!',
				], 200);
			} else {
				$this->response([
					'status'  => 'Error',
					'message' => 'Error on updating data account!',
				], 400);
			}
        } else {
            $this->response([
                'status'  => 'Error',
				'message' => 'Please check your data!',
            ], 400);
		}
	}

	public function profile_get()
    {
		$token  = $this->authorization_token->validateToken();
		$userID = $token['data']->user_account_id;
		
		$join = [
			['user_types', 	  'user_accounts.user_type_id = user_types.user_type_id', 	'LEFT'],
			['user_details',  'user_accounts.user_account_id = user_details.user_account_id', 'LEFT'],
			['field_office',  'user_accounts.field_office_id = field_office.ID', 'LEFT'],
			['position',      'user_accounts.position_id     = position.position_id', 'LEFT'],
		];

		$where = [
			'user_accounts.user_account_id' => $userID,
		];

        $params = [
            'select'   => '
                user_accounts.user_account_id,
                user_details.first_name,
                user_details.middle_name,
                user_details.last_name,
                user_accounts.email_address,
                user_details.contact_number,
                user_types.user_type_description,
                field_office.NAME AS office_name,
                position.position_name,
                user_details.created_at,
            ',
        ];

		$user = $this->User_accounts_model->get($where, null, $join, $params);

		if ($user) {
			$this->response([
				'status' => 'Success',
				'message' => 'Success fetching user data!',
				'payload' => $user
			], 200);
		} else {
			$this->response([
				'status'=>'Error',
				'message'=>'Error fetching'
			], 404);
		}
	}

	public function updateProfile_post()
    {
		$payload = json_decode(file_get_contents('php://input'));
		$decodedToken = $this->authorization_token->validateToken();
		$userID = $decodedToken['data']->user_account_id;

		if ($payload != null) {
			$email_address   = $payload->email_address   ?? null;
			$first_name      = $payload->first_name    	 ?? null;
			$middle_name     = $payload->middle_name     ?? null;
			$last_name     	 = $payload->last_name    	 ?? null;
			$contact_number  = $payload->contact_number  ?? null;

            $data = array(
                'email_address' 	=> $email_address,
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
				], 404);
			}
		
        } else {
            $this->response( [
                'status'  => 'Error',
				'message' => 'Please check your data!',
            ], 404);
		}
	}

    public function get_get()
    {
        $userId = $this->get('user_account_id');

        if (isset($userId)) {
            $this->getByID($userId);
        } else {
            $this->getAll();
        }
	}

	public function getByID($userId) 
    {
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

	public function getAll() 
    {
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
		$total      = $this->User_accounts_model->list_all($where, null, null, null, $join, array_merge($params, ['return_count' => true]));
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
	
	public function login_post()
    {
		$payload = json_decode(file_get_contents('php://input'));

		if (!empty($payload->email_address) && !empty($payload->password)) {
            $email    = $payload->email_address;
            $password = $payload->password;

            if (isset($payload->encrypted) && $payload->encrypted == true) {
                $users = $this->User_accounts_model->list_all(['user_accounts.deleted_at' => null]);

                if ($users) {
                    foreach ($users as $u) {
                        if (md5($u->email_address) == $email) {
                            $email = $u->email_address;
                            break;
                        }
                    }
                }
            }

			$join = [
				['user_types',   'user_accounts.user_type_id = user_types.user_type_id',         'LEFT'],
				['user_details', 'user_accounts.user_account_id = user_details.user_account_id', 'LEFT'],
			];
			$where = [
				'user_accounts.email_address' => $email,
                'user_accounts.deleted_at'    => null,
			];
			$result = $this->User_accounts_model->get($where, null,$join);

			if ($result) {
				$userpass = $this->encryption->decrypt($result['password']);

                if (isset($payload->encrypted) && $payload->encrypted == true) {
                    $userpass = md5($userpass);
                }

				if ($userpass == $password) {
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

				}
			}
		}

        $this->response([
            'status'  => 'Error',
            'message' => 'The email or password you entered did not match our records. Please double-check and try again.'
        ], 404);
	}

    public function updatePassword_post()
    {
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
					], 404);
				}

			} else {
				$this->response( [
					'status'  => 'Error',
					'message' => 'The current password you entered did not match our records. Please double-check and try again.'
				], 404);
			}
		}
    }

    public function updateUserPass_post()
    {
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
				], 404);
			}
		}
    }

    public function delete_post()
    {
		$token   = $this->authorization_token->validateToken();
		$userID  = $token['data']->user_account_id;
		$payload = json_decode(file_get_contents('php://input'));

        if ($payload != null) {
            $data   = (array) $payload;
            $config = [
                [
                    'field' => 'user_account_id',
                    'label' => 'User Account ID',
                    'rules' => 'trim|required',
                ],
            ];

            $this->form_validation->set_data($data);
            $this->form_validation->set_rules($config);

            if (!$this->form_validation->run()) {
                $this->response([
                    'status'  => 'ERROR',
                    'message' => validation_errors(),
                    'errors'  => $this->form_validation->error_array()
                ], 400);
            }

            $delete = $this->User_accounts_model->update(['deleted_at' => date('Y-m-d H:i:sa')], $data['user_account_id']);
            
            if ($delete) {
                $userlogsData = array(
                    'user_account_id'      => $userID,
                    'user_log_description' => "Admin deleted a user",
                    'old_values'           => $data['user_account_id'],
                    'created_at'           => date('Y-m-d H:i:sa'),
                );
                $userLogs= $this->User_logs_model->create($userlogsData);

                $this->response([
                    'status'  => 'SUCCESS',
                    'message' => 'Success updating data!',
                ], 200);
            } else {
                $this->response([
                    'status'  => 'ERROR',
                    'message' => 'Error updating data!'
                ], 400);
            }     
        } else {
            $this->response([
                'status'  => 'ERROR',
				'message' => 'Please check your data!'
            ], 400);
		}
    }
}
