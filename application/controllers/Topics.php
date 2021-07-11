<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use chriskacerguis\RestServer\RestController;

class Topics extends RestController {

    public function get_get() 
    {
        $id = $this->get('topic_id');

        if (isset($id)) {
            $this->getByID($id);
        } else {
            $this->getAll();
        }
	}

    public function getAll() 
    {
        $limit      = $this->get('limit')      ?? null;
        $offset     = $this->get('offset')     ?? null;
        $like       = $this->get('like')       ?? null;
        $meeting_id = $this->get('meeting_id') ?? null;

        $where  = ['topics.deleted_at' => null];

        if (isset($meeting_id)) {
            $where['meeting_id'] = $meeting_id;
        }

		$results    = $this->Topics_model->list_all($where, $limit, $offset, 'created_at DESC');
		$total      = $this->Topics_model->list_all($where, null, null, 'created_at DESC', null, ['return_count' => true]);
        $totalPages = $limit ? ceil($total / $limit) : 1;

		if ($results) {
			$this->response([
                'status'     => 'Success',
                'message'    => 'Success fetching data!',
                'payload'    => $results,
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
			'topics.topic_id' => $id,
			'topics.deleted_at'  => null,
		];

		$row = $this->Topics_model->get($where);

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
            $data = (array) $payload;

            $config = [
                [
                    'field' => 'meeting_id',
                    'label' => 'Meeting ID',
                    'rules' => 'required',
                ], 
                [
                    'field' => 'subject_matter',
                    'label' => 'Subject Matter',
                    'rules' => 'required',
                ],
                [
                    'field' => 'summary',
                    'label' => 'Summary of Discussion',
                    'rules' => 'required',
                ],
                [
                    'field' => 'resolution',
                    'label' => 'Agreement / Resolution',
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
            
            $create = $this->Topics_model->create($data, true);

            if ($create) {
                $dataLogs = array(
                    'user_account_id'      => $userIDFromToken,
                    'user_log_description' => "User created topic",
                );
                $userLogs = $this->User_logs_model->create($dataLogs);

                $this->response([
                    'status'  => 'Success',
                    'message' => 'Success inserting data!',
                    'payload' => $create,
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
            $data = (array) $payload;
            $config = [
                [
                    'field' => 'topic_id',
                    'label' => 'Topic ID',
                    'rules' => 'required',
                ], 
                [
                    'field' => 'meeting_id',
                    'label' => 'Meeting ID',
                    'rules' => 'required',
                ], 
                [
                    'field' => 'subject_matter',
                    'label' => 'Subject Matter',
                    'rules' => 'required',
                ],
                [
                    'field' => 'summary',
                    'label' => 'Summary of Discussion',
                    'rules' => 'required',
                ],
                [
                    'field' => 'resolution',
                    'label' => 'Agreement / Resolution',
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

            $current = $this->Topics_model->get($data['topic_id']);
            $update  = $this->Topics_model->update($data, $data['topic_id']);

            if ($update) {
                $dataLogs = array(
                    'user_account_id'       => $userIDFromToken,
                    'user_log_description'  => 'User updated a topic',
                    'old_values'            => json_encode($current),
                    'new_values'            => json_encode($data),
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
                    'field' => 'topic_id',
                    'label' => 'Topic ID',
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

            $delete = $this->Topics_model->update(['deleted_at' => date('Y-m-d H:i:sa')], $data['topic_id']);
            
            if ($delete) {
                $userlogsData = array(
                    'user_account_id'      => $userID,
                    'user_log_description' => 'Admin deleted a topic',
                    'old_values'           => $data['topic_id'],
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