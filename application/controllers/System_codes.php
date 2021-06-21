<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use chriskacerguis\RestServer\RestController;

class System_codes extends RestController {

    public function get_get() {
        $limit   = $this->get('limit')   ?? null;
        $offset  = $this->get('offset')  ?? null;
        $like    = $this->get('like')    ?? null;
        $exclude = $this->get('exclude') ?? null;

		$params = [
            'like'     => [
                ['system_codes.KEY_', $like],
                ['system_codes.VALUE_', $like, null, 'or'],
            ],
            'group_by' => 'system_codes.ID',
        ];
        
		$sc         = $this->System_codes_model->list_all(null, $limit, $offset, null, null, $params);
		$total      = $this->System_codes_model->list_all(null, null, null, null, null, $params = ['return_count' => true]);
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
    public function create_post(){
		$payload = json_decode(file_get_contents('php://input'));
		$decodedToken = $this->authorization_token->validateToken();
		$userIDFromToken = $decodedToken['data']->user_account_id;

		if ($payload != null) {
            $data   = (array) $payload;
			$where = [
				'KEY_' => $data['KEY_'],
			];
			$checkkey = $this->System_codes_model->get($where);
			if($checkkey){
					$this->response( [
						'status' => 'Erorr',
						'message' => 'Key already existing!',
					], 404);
				
				exit();
			}
			$where = [
				'VALUE_' => $data['VALUE_'],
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
                    'field' => 'KEY_',
                    'label' => 'Key region',
                    'rules' => 'trim|required',
                ],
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
    
    public function update_post(){
		$payload = json_decode(file_get_contents('php://input'));
		$decodedToken = $this->authorization_token->validateToken();
		$userIDFromToken = $decodedToken['data']->user_account_id;

		if ($payload != null) {
            $data   = (array) $payload;
			$where = [
				'KEY_' => $data['KEY_'],
			];
			$checkkey = $this->System_codes_model->get($where);
			if($checkkey){
					$this->response( [
						'status' => 'Erorr',
						'message' => 'Key already existing!',
					], 404);
				
				exit();
			}
			$where = [
				'VALUE_' => $data['VALUE_'],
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
                    'field' => 'KEY_',
                    'label' => 'Key region',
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
}