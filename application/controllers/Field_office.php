<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use chriskacerguis\RestServer\RestController;

class Field_office extends RestController {

    public function get_get() 
    {
        $id = $this->get('office_id');

        if (isset($id)) {
            $this->getByID($id);
        } else {
            $this->getAll();
        }
	}

    public function getAll() 
    {
        $limit   = $this->get('limit')   ?? null;
        $offset  = $this->get('offset')  ?? null;
        $like    = $this->get('like')    ?? null;
        $exclude = $this->get('exclude') ?? null;

        $where  = ['field_office.deleted_at' => null];
        $join   = ['system_codes', 'field_office.REGION = system_codes.ID', 'LEFT'];
		$params = [
            'like'     => [
                ['field_office.NAME', $like],
                ['system_codes.VALUE_', $like, null, 'or'],
            ],
            'group_by' => 'field_office.ID',
            'select'   => '
                field_office.ID AS office_id,
                field_office.NAME AS office_name,
                field_office.CREATEDATE AS created_at,
                field_office.REGION AS region_id,
                system_codes.VALUE_ AS region_name,
            ',
        ];
        
		$fo         = $this->Field_office_model->list_all($where, $limit, $offset, 'created_at DESC', $join, $params);
		$total      = $this->Field_office_model->list_all($where, null, null, null, $join, array_merge($params, ['return_count' => true]));
        $totalPages = $limit ? ceil($total / $limit) : 1;

		if($fo){
			$this->response([
                'status'     => 'Success',
                'message'    => 'Success fetching data!',
                'payload'    => $fo,
                'limit'      => $limit,
                'offset'     => $offset,
                'like'       => $like,
                'total'      => $total,
                'totalPages' => $totalPages
            ], 200);
		} else {
			$this->response([
				'status'  => 'Error',
				'message' => 'Error fetching'
			], 404);
		}
	}

    public function getByID($id) 
    {
		$where  = [
			'field_office.ID'         => $id,
			'field_office.deleted_at' => null,
		];

        $join   = ['system_codes', 'field_office.REGION = system_codes.ID', 'LEFT'];

        $params = [
            'select'   => '
                field_office.ID AS office_id,
                field_office.NAME AS office_name,
                field_office.REGION AS region_id,
                system_codes.VALUE_ AS region_name,
                field_office.CREATEDATE AS created_at,
            ',
        ];

		$row = $this->Field_office_model->get($where, null, $join, $params);

		if ($row) {
			$this->response([
				'status'  => 'Success',
				'message' => 'Success fetching data!',
				'payload' => $row
			], 200);
		} else {
			$this->response([
				'status'  => 'Error',
				'message' => 'Error fetching'
			], 404);
		}
	}

    public function create_post(){
		$payload = json_decode(file_get_contents('php://input'));
		$decodedToken = $this->authorization_token->validateToken();
		$userIDFromToken = $decodedToken['data']->user_account_id;

		if ($payload != null) {
            $data   = (array) $payload;
			$where = [
				'NAME' => $data['NAME'],
                // 'deleted_at' => null,
			];
			$checkname = $this->Field_office_model->get($where);
			if($checkname){
					$this->response( [
						'status' => 'Erorr',
						'message' => 'Office name already existing!',
					], 404);
				
				exit();
			}
            $config = [
                [
                    'field' => 'NAME',
                    'label' => 'Name office',
                    'rules' => 'required',
                ],
                [
                    'field' => 'REGION',
                    'label' => 'Region',
                    'rules' => 'required',
                ],
            ];

            $this->form_validation->set_data($data);
            $this->form_validation->set_rules($config);

            if (!$this->form_validation->run()) $this->response([
                'status'  => 'ERROR',
                'message' => validation_errors(),
                'errors'  => $this->form_validation->error_array()
            ], 400);
            
            $data['CREATEDBY'] = $userIDFromToken;
            $data['CREATEDATE '] = date('Y-m-d H:i:sa');
            $data['ENABLED'] = "1";

            $fo = $this->Field_office_model->create($data, true);
            if ($fo) {
                $dataLogs = array(
                    'user_account_id' => $userIDFromToken,
                    'user_log_description' => "User created field office",
                    'created_at' => date('Y-m-d H:i:sa'),
                );
                $userLogs = $this->User_logs_model->create($dataLogs);
                $this->Unified_model->create_field_office($data, true);

                $this->response([
                    'status'  => 'Success',
                    'message' => 'Success inserting data!',
                    'payload' => $fo,
                ], 200);
            } else {
                $this->response([
                    'status'  => 'Error',
                    'message' => 'Please check your data!'
                ], 400);
            }
        }
    }
    
    public function update_post(){
		$payload = json_decode(file_get_contents('php://input'));
		$decodedToken = $this->authorization_token->validateToken();
		$userIDFromToken = $decodedToken['data']->user_account_id;

		if ($payload != null) {
            $data   = (array) $payload;
			$where = [
				'NAME' => $data['NAME'],
                // 'deleted_at' => null,
			];
			$checkkey = $this->Field_office_model->get($where);
			if($checkkey){
					$this->response( [
						'status' => 'Erorr',
						'message' => 'Office name already existing!',
					], 404);
				
				exit();
			}
            $config = [
                [
                    'field' => 'ID',
                    'label' => 'ID',
                    'rules' => 'required',
                ],
                [
                    'field' => 'NAME',
                    'label' => 'Name office',
                    'rules' => 'required',
                ],
                [
                    'field' => 'REGION',
                    'label' => 'Region',
                    'rules' => 'required',
                ],
            ];

            $this->form_validation->set_data($data);
            $this->form_validation->set_rules($config);

            if (!$this->form_validation->run()) $this->response([
                'status'  => 'ERROR',
                'message' => validation_errors(),
                'errors'  => $this->form_validation->error_array()
            ], 400);
            
            $data['UPDATEDATE'] = date('Y-m-d H:i:sa');

            $userLogsGet = $this->Field_office_model->get($data['ID']);
            $sc = $this->Field_office_model->update($data, $data['ID']);
            if ($sc) {
                $dataLogs = array(
                    'user_account_id' => $userIDFromToken,
                    'user_log_description' => "User updated field office",
                    'old_values' => $userLogsGet['NAME']. " | " .$userLogsGet['REGION'],
                    'new_values' => $data['NAME']. " | " .$data['REGION'],
                    'created_at' => date('Y-m-d H:i:sa'),
                );
                $userLogs = $this->User_logs_model->create($dataLogs);

                $this->response([
                    'status'  => 'Update',
                    'message' => 'Success updating data!',
                ], 200);
            } else {
                $this->response([
                    'status'  => 'Error',
                    'message' => 'Please check your data!'
                ], 400);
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
                    'field' => 'office_id',
                    'label' => 'Office ID',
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

            $where = [
                'field_office.ID'          => $data['office_id'],
                'field_office.deleted_at'  => null,
                'user_accounts.deleted_at' => null,
            ];

            $join = ['user_accounts', 'user_accounts.field_office_id = field_office.ID'];
            
            $dependentUsers = $this->Field_office_model->list_all($where, null, null, null, $join);

            if ($dependentUsers) {
                $this->response([
                    'status'  => 'ERROR',
                    'message' => 'One or more Users are still under this Office. Delete or Re-assign them and then try again.'
                ], 400);
            }

            $delete = $this->Field_office_model->update(['deleted_at' => date('Y-m-d H:i:sa')], $data['office_id']);
            
            if ($delete) {
                $userlogsData = array(
                    'user_account_id'      => $userID,
                    'user_log_description' => "Admin deleted an office",
                    'old_values'           => $data['office_id'],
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