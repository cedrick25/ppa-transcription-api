<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use chriskacerguis\RestServer\RestController;

class Field_office extends RestController {

    public function get_get() {
        
        $limit   = $this->get('limit')   ?? null;
        $offset  = $this->get('offset')  ?? null;
        $like    = $this->get('like')    ?? null;
        $exclude = $this->get('exclude') ?? null;

		$params = [
            'like'     => [
                ['field_office.NAME', $like],
            ],
            'group_by' => 'field_office.ID',
        ];
        
		$fo         = $this->Field_office_model->list_all(null, $limit, $offset, null, null, $params);
		$total      = $this->Field_office_model->list_all(null, null, null, null, null, $params = ['return_count' => true]);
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
    public function create_post(){
		$payload = json_decode(file_get_contents('php://input'));
		$decodedToken = $this->authorization_token->validateToken();
		$userIDFromToken = $decodedToken['data']->user_account_id;

		if ($payload != null) {
            $data   = (array) $payload;
			$where = [
				'NAME' => $data['NAME'],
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
}