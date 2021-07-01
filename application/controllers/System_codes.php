<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use chriskacerguis\RestServer\RestController;

class System_codes extends RestController {

    public function get_get() 
    {
        $id = $this->get('region_id');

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

        $where = ['system_codes.deleted_at' => null];

		$params = [
            'like'     => [
                ['system_codes.KEY_', $like],
                ['system_codes.VALUE_', $like, null, 'or'],
            ],
            'group_by' => 'system_codes.ID',
            'select'   => '
                system_codes.ID AS region_id,
                system_codes.VALUE_ AS region_name,
                system_codes.CREATEDATE AS created_at,
            ',
        ];
        
		$sc         = $this->System_codes_model->list_all($where, $limit, $offset, 'created_at DESC', null, $params);
		$total      = $this->System_codes_model->list_all($where, null, null, null, null, array_merge($params, ['return_count' => true]));
        $totalPages = $limit ? ceil($total / $limit) : 1;

		if($sc){
			$this->response([
                'status'     => 'Success',
                'message'    => 'Success fetching data!',
                'payload'    => $sc,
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
		$where = [
			'system_codes.ID'         => $id,
			'system_codes.deleted_at' => null,
		];

        $params = [
            'select'   => '
                system_codes.ID AS region_id,
                system_codes.VALUE_ AS region_name,
                system_codes.CREATEDATE AS created_at,
            ',
        ];

		$row = $this->System_codes_model->get($where, null, null, $params);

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
            $data  = (array) $payload;
			$where = [
				'VALUE_'     => $data['VALUE_'],
                // 'deleted_at' => null,
			];
			$checkvalue = $this->System_codes_model->get($where);
			if($checkvalue){
					$this->response( [
						'status' => 'Erorr',
						'message' => 'Value already existing!',
					], 404);
				
				exit();
			}

            $config = [
                [
                    'field' => 'VALUE_',
                    'label' => 'Value region',
                    'rules' => 'trim|required',
                ],
            ];

            $this->form_validation->set_data($data);
            $this->form_validation->set_rules($config);

            if (!$this->form_validation->run()) $this->response([
                'status'  => 'ERROR',
                'message' => validation_errors(),
                'errors'  => $this->form_validation->error_array()
            ], 400);
            
            $key = strtoupper(str_replace(' ', '_', $data['VALUE_']));
            $key_val = "REGION_". $key;
            
            $data['KEY_'] = $key_val;
            $data['CREATEDBY'] = $userIDFromToken;
            $data['CREATEDATE '] = date('Y-m-d H:i:sa');
            $data['CATEGORY_'] = "REGION";

            $sc = $this->System_codes_model->create($data, true);
            if ($sc) {
                $dataLogs = array(
                    'user_account_id' => $userIDFromToken,
                    'user_log_description' => "User created region",
                    'created_at' => date('Y-m-d H:i:sa'),
                );
                $userLogs = $this->User_logs_model->create($dataLogs);
                $this->Unified_model->create_system_codes($data, true);
                $this->response([
                    'status'  => 'Success',
                    'message' => 'Success inserting data!',
                    'payload' => $sc,
                ], 200);
            } else {
                $this->response([
                    'status'  => 'Error',
                    'message' => 'Please check your data!'
                ], 400);
            }
        }
    }
    
    public function update_post()
    {
		$payload = json_decode(file_get_contents('php://input'));
		$decodedToken = $this->authorization_token->validateToken();
		$userIDFromToken = $decodedToken['data']->user_account_id;

		if ($payload != null) {
            $data  = (array) $payload;

			$where = [
				'VALUE_' => $data['VALUE_'],
                // 'deleted_at' => null,
			];
			$checkvalue = $this->System_codes_model->get($where);
			if($checkvalue){
					$this->response( [
						'status' => 'Erorr',
						'message' => 'Value already existing!',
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
                    'field' => 'VALUE_',
                    'label' => 'Value region',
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
            
            $key = strtoupper(str_replace(' ', '_', $data['VALUE_']));
            $key_val = "REGION_". $key;
            
            $data['KEY_'] = $key_val;
            $data['UPDATEDATE'] = date('Y-m-d H:i:sa');

            $userLogsGet = $this->System_codes_model->get($data['ID']);
            $sc = $this->System_codes_model->update($data, $data['ID']);
            if ($sc) {
                $dataLogs = array(
                    'user_account_id' => $userIDFromToken,
                    'user_log_description' => "User updated region",
                    'old_values' => $userLogsGet['KEY_']. " | " .$userLogsGet['VALUE_'],
                    'new_values' => $data['KEY_']. " | " .$data['VALUE_'],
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
                    'field' => 'region_id',
                    'label' => 'Region ID',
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
                'system_codes.ID'         => $data['region_id'],
                'system_codes.deleted_at' => null,
                'field_office.deleted_at' => null,
            ];

            $join = ['field_office', 'field_office.REGION = system_codes.ID'];
            
            $dependentOffices = $this->System_codes_model->list_all($where, null, null, null, $join);

            if ($dependentOffices) {
                $this->response([
                    'status'  => 'ERROR',
                    'message' => 'One or more Offices are still under this Region. Delete or Re-assign them and then try again.'
                ], 400);
            }

            $delete = $this->System_codes_model->update(['deleted_at' => date('Y-m-d H:i:sa')], $data['region_id']);
            
            if ($delete) {
                $userlogsData = array(
                    'user_account_id'      => $userID,
                    'user_log_description' => "Admin deleted a Region",
                    'old_values'           => $data['region_id'],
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