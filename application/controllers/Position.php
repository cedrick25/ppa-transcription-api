<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use chriskacerguis\RestServer\RestController;

class Position extends RestController {

    public function get_get() 
    {
        $id = $this->get('position_id');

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

        $where  = ['position.deleted_at' => null];

		$params = [
            'like'     => [
                ['position.position_name', $like],
            ],
            'group_by' => 'position.position_id',
        ];

		$position   = $this->Position_model->list_all($where, $limit, $offset, 'created_at DESC', null, $params);
		$total      = $this->Position_model->list_all($where, null, null, 'created_at DESC', null, array_merge($params, ['return_count' => true]));
        $totalPages = $limit ? ceil($total / $limit) : 1;

		if($position){
			$this->response([
                'status'     => 'Success',
                'message'    => 'Success fetching data!',
                'payload'    => $position,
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
			'position.position_id' => $id,
			'position.deleted_at'  => null,
		];

		$row = $this->Position_model->get($where);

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
				'position_name' => $data['position_name'],
                'deleted_at' => null,
			];
			$checkname = $this->Position_model->get($where);
			if($checkname){
					$this->response( [
						'status' => 'Erorr',
						'message' => 'Position name already existing!',
					], 404);
				
				exit();
			}
            $config = [
                [
                    'field' => 'position_name',
                    'label' => 'Position name',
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
            
            $data['created_by'] = $userIDFromToken;
            $data['created_at'] = date('Y-m-d H:i:sa');

            $position = $this->Position_model->create($data, true);
            if ($position) {
                $dataLogs = array(
                    'user_account_id' => $userIDFromToken,
                    'user_log_description' => "User created position",
                    'created_at' => date('Y-m-d H:i:sa'),
                );
                $userLogs = $this->User_logs_model->create($dataLogs);

                $this->response([
                    'status'  => 'Success',
                    'message' => 'Success inserting data!',
                    'payload' => $position,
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
				'position_name' => $data['position_name'],
                'deleted_at' => null,
			];
			$checkname = $this->Position_model->get($where);
			if($checkname){
					$this->response( [
						'status' => 'Erorr',
						'message' => 'Position name already existing!',
					], 404);
				
				exit();
			}
            $config = [
                [
                    'field' => 'position_id',
                    'label' => 'Position id',
                    'rules' => 'required',
                ], 
                [
                    'field' => 'position_name',
                    'label' => 'Position name',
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
            
            $data['updated_at'] = date('Y-m-d H:i:sa');

            $userLogsGet = $this->Position_model->get($data['position_id']);
            $position = $this->Position_model->update($data, $data['position_id']);
            if ($position) {
                $dataLogs = array(
                    'user_account_id' => $userIDFromToken,
                    'user_log_description' => "User updated region",
                    'old_values' => $userLogsGet['position_name'],
                    'new_values' => $data['position_name'],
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
                    'field' => 'position_id',
                    'label' => 'Position ID',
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
                'position.position_id'          => $data['position_id'],
                'position.deleted_at'  => null,
                'user_accounts.deleted_at' => null,
            ];

            $join = ['user_accounts', 'user_accounts.position_id = position.position_id'];
            
            $dependentUsers = $this->Position_model->list_all($where, null, null, null, $join);

            if ($dependentUsers) {
                $this->response([
                    'status'  => 'ERROR',
                    'message' => 'One or more Users are still under this Position. Delete or Re-assign them and then try again.'
                ], 400);
            }

            $delete = $this->Position_model->update(['deleted_at' => date('Y-m-d H:i:sa')], $data['position_id']);
            
            if ($delete) {
                $userlogsData = array(
                    'user_account_id'      => $userID,
                    'user_log_description' => "Admin deleted a position",
                    'old_values'           => $data['position_id'],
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