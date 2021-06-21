<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use chriskacerguis\RestServer\RestController;

class Position extends RestController {

    public function get_get() {
        
        $limit   = $this->get('limit')   ?? null;
        $offset  = $this->get('offset')  ?? null;
        $like    = $this->get('like')    ?? null;
        $exclude = $this->get('exclude') ?? null;

		$params = [
            'like'     => [
                ['position.position_name', $like],
            ],
            'group_by' => 'position.position_id',
        ];

		$position   = $this->Position_model->list_all(null, $limit, $offset, null, null, $params);
		$total      = $this->Position_model->list_all(null, null, null, null, null, $params = ['return_count' => true]);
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
    public function create_post(){
		$payload = json_decode(file_get_contents('php://input'));
		$decodedToken = $this->authorization_token->validateToken();
		$userIDFromToken = $decodedToken['data']->user_account_id;

		if ($payload != null) {
            $data   = (array) $payload;
			$where = [
				'position_name' => $data['position_name'],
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
            
            $data['position_created_by'] = $userIDFromToken;
            $data['position_created_date '] = date('Y-m-d H:i:sa');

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
            
            $data['position_updated_date'] = date('Y-m-d H:i:sa');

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
}