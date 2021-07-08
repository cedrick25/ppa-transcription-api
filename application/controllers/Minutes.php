<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use chriskacerguis\RestServer\RestController;

class Minutes extends RestController {

    public function upsert_post() 
    {
		$payload = json_decode(file_get_contents('php://input'));

		if ($payload != null) {
            $data   = (array) $payload;
            $config = [
                [
                    'field' => 'meeting_id',
                    'label' => 'Meeting ID',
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

            $token  = $this->authorization_token->validateToken();
            $userID = $token['data']->user_account_id;
            
            // Upsert minutes
            $minutesData = [
                'meeting_id'    => $data['meeting_id'],
                'meeting_venue' => $data['meeting_venue'] ?? null,
                'preliminaries' => $data['preliminaries'] ?? null,
                'reading'       => $data['reading'] ?? null,
                'remarks'       => $data['remarks'] ?? null,
            ];

            $minutes = $this->Minutes_model->get(['meeting_id' => $data['meeting_id']]);
            
            if (!$minutes) {
                $this->Minutes_model->create($minutesData);
            } else {
                $this->Minutes_model->update($minutesData, $minutes['minutes_id']);
            }

            // Delete ALL moderators of the meeting
            $this->Moderators_model->update(['deleted_at' => date('Y-m-d H:i:sa')], [
                'meeting_id' => $data['meeting_id'],
                'deleted_at' => null,
            ]);

            // Batch insert updated list of moderators
            $groups = [
                'AUTHOR'   => $data['authors'],
                'REVIEWER' => $data['reviewers'],
                'APPROVER' => $data['approvers'],
            ];

            $moderators = [];

            foreach($groups as $group => $items) {
                foreach($items as $m) {
                    $moderators[] = [
                        'meeting_id'      => $data['meeting_id'],
                        'moderator_type'  => $group,
                        'user_account_id' => $m->value,
                    ];
                }
            }

            if (!empty($moderators)) {
                $this->Moderators_model->batch_insert($moderators);
            }

        } else {
            $this->response([
                'status'  => 'ERROR',
				'message' => 'Empty Payload.'
            ], 400);
		}
    }
}
