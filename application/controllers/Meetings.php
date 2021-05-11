<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use chriskacerguis\RestServer\RestController;

class Meetings extends RestController {
	
	public function fetchAllMeetings_get(){
        $limit  = $this->get('limit')  ?? null;
        $offset = $this->get('offset') ?? null;
        $like   = $this->get('like')   ?? null;
        
		$join = [
			['user_account_details', 'meetings.UA_ID = user_account_details.UA_ID', 'LEFT']
		];
        
        $params = [
            'like'     => ['meetings.M_NAME', $like],
            'group_by' => 'meetings.M_ID',
        ];

		$meetings   = $this->Meetings_model->list_all(null, $limit, $offset, null, $join, $params);
		$total      = $this->Meetings_model->list_all(null, null, null, null, null, array_merge($params, ['return_count' => true]));
        $totalPages = $limit ? ceil($total / $limit) : 1;

        if ($meetings) {
			$this->response([
				'status'     => 'SUCCESS',
				'message'    => 'SUCCESS FETCHING USER DATA!',
				'payload'    => $meetings,
                'total'      => $total,
                'totalPages' => $totalPages,
                'limit'      => $limit,
                'offset'     => $offset,
                'like'       => $like,
			], 200);
		} else {
			$this->response([
				'status'  => 'ERROR',
				'message' => 'ERROR FETCHING',
			], 404);
		}
	}

    public function createMeeting_post(){
		$payload = json_decode(file_get_contents('php://input'));

		if ($payload != null) {
            $data   = (array) $payload;
            $config = [
                [
                    'field' => 'M_NAME',
                    'label' => 'Meeting Name',
                    'rules' => 'required|min_length[3]',
                ],
                [
                    'field' => 'M_SCHEDULE_DATE',
                    'label' => 'Meeting Schedule Date',
                    'rules' => 'required',
                ],
                [
                    'field' => 'M_SCHEDULE_START',
                    'label' => 'Meeting Start Time',
                    'rules' => 'required',
                ],
                [
                    'field' => 'M_SCHEDULE_END',
                    'label' => 'Meeting End Time',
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

            $token  = $this->authorization_token->validateToken();
            $userID = $token['data']->UA_ID;
            
            $data['UA_ID'] = $userID;
            $data['M_CREATED_AT'] = date('Y-m-d h:i:sa');

            // Convert Dates to 24H format
            $data['M_SCHEDULE_START'] = date('H:i', strtotime($payload->M_SCHEDULE_START));
            $data['M_SCHEDULE_END']   = date('H:i', strtotime($payload->M_SCHEDULE_END));

            $startDateTime   = $data['M_SCHEDULE_DATE'] . ' ' . $data['M_SCHEDULE_START'];
            $currentDateTime = date('Y-m-d H:i');

            // echo $currentDateTime; 
            if($startDateTime >= $currentDateTime){
                $whereStart = [
                    'M_SCHEDULE_START' => $payload->M_SCHEDULE_START,
                ];
                // $whereEnd = [
                    // 'M_SCHEDULE_END' => $payload->M_SCHEDULE_END,
                // ];
                $checkConflictScheduleStart = $this->Meetings_model->get($whereStart);
                // $checkConflictScheduleEnd = $this->Meetings_model->get($whereEnd);

                if($checkConflictScheduleStart){
                        $this->response( [
                            'status' => 'ERROR',
                            'message' => 'EXISTING SCHEDULE START!',
                        ], 404);
                    exit();
                }

                $meeting = $this->Meetings_model->create($data);

                if ($meeting) {
                    $this->response( [
                        'status' => 'SUCCESS',
                        'message' => 'SUCCESS INSERTING DATA!',
                        'payload' => $meeting
                    ], 200 );
                } else {
                    $this->response( [
                        'status'=>'ERROR',
                        'message' => 'ERROR ON INSERTING DATA!'
                    ], 400 );
                }

            } else {
                $this->response( [
                    'status'=>'ERROR',
                    'message' => 'SCHEDULE START MUST BE GREATER THAN EQUAL TO CURRENT DATE!',
                    'tes' => $startDateTime . $currentDateTime
                ], 400 );
            }
        } else {
            $this->response( [
                'status'=>'ERROR',
				'message' => 'PLEASE CHECK YOUR DATA!'
            ], 400 );
		}
    }

    public function joinMeeting_get(){
		$decodedToken = $this->authorization_token->validateToken();
		$userIDFromToken = $decodedToken['data']->UA_ID;
        
        $where = [
            'M_ID' => $this->get( 'M_ID' ),
            'UA_ID' => $userIDFromToken,
        ];
        $checkIfExist = $this->Participants_model->get($where);
        if (!$checkIfExist) {
            
            $data = array(
                'M_ID' => $this->get( 'M_ID' ),
                'UA_ID' => $userIDFromToken,
                'P_CREATED_AT' => date('Y-m-d h:i:sa')
            );

            $joinMeeting = $this->Participants_model->create($data);

            if ($joinMeeting) {
				$this->response( [
                    'status' => 'SUCCESS',
                    'message' => 'SUCCESS JOIN MEETING!'
				], 200 );
            }

        }else {
            $this->response( [
                'status' => 'ERROR',
                'message' => 'USER ALREADY JOINED!',
            ], 404 );
        }
    }
    public function insertTranscription_post(){
		$payload = json_decode(file_get_contents('php://input'));
        
		$decodedToken = $this->authorization_token->validateToken();
		$userIDFromToken = $decodedToken['data']->UA_ID;

		if ($payload != null) {
            $data = array(
                'M_ID' => $payload->M_ID,
                'UA_ID' => $userIDFromToken,
                'S_TRANSCRIPTION' => $payload->S_TRANSCRIPTION,
                'M_CREATED_AT' => date('Y-m-d h:i:sa')
            );
            $insertStatement = $this->Statements_model->create($data);
            if($insertStatement){
                $this->response( [
                    'status' => 'SUCCESS',
                    'message' => 'SUCCESS INSERTING DATA!',
                    'payload' => $insertStatement
                ], 200 );
            }else{
                $this->response( [
                    'status'=>'ERROR',
                    'message' => 'ERROR ON INSERTING DATA!'
                ], 404 );
            }
        } else {
            $this->response( [
                'status'=>'ERROR',
				'message' => 'PLEASE CHECK YOUR DATA!'
            ], 404 );
		}
    }
    public function listAllTranscriptionByMeetingID_get(){
        $join = [
            ['user_account_details', 'statements.UA_ID = user_account_details.UA_ID', 'LEFT']
        ];
        $where = [
            'statements.M_ID' => $this->get( 'M_ID' ),
        ];
        $limit = $this->get('limit');
        $offset = $this->get('offset');
        $like = $this->get('like');
        
		$total = $this->Statements_model->list_all($where, null, null, null, null, $params = ['return_count' => true]);
        $listAllTranscription = $this->Statements_model->list_all($where, $limit, $offset, null, $join, $params = ['like' => ['statements.S_TRANSCRIPTION' , $like], true]);
        $totalPages = $total / $limit;
        if($listAllTranscription){
            $this->response( [
                'status' => 'SUCCESS',
                'message' => 'SUCCESS FETCHING DATA!',
                'payload' => $listAllTranscription,
                'limit' => $limit,
                'offset' => $offset,
                'like' => $like,
                'total' => $total,
                'totalPages' => $totalPages
            ], 200 );
        }else{
            $this->response( [
                'status'=>'ERROR',
                'message' => 'ERROR ON FETCHING DATA!'
            ], 404 );
        }
        
    }
    public function listAllTranscriptionByUserID_get(){
		$decodedToken = $this->authorization_token->validateToken();
		$userIDFromToken = $decodedToken['data']->UA_ID;
        $join = [
            ['user_account_details', 'statements.UA_ID = user_account_details.UA_ID', 'LEFT']
        ];
        $where = [
            'statements.M_ID' => $this->get( 'M_ID' ),
            'statements.UA_ID' => $userIDFromToken,
        ];
        $listAllTranscription = $this->Statements_model->list_all($where, $this->get('limit'), $this->get('offset'), null, $join, $params = ['like' => ['statements.S_TRANSCRIPTION' , $this->get('like')]], true);
		$total = $this->Statements_model->list_all($where, null, null, null, null, $params = ['return_count' => true]);
        $totalPages = $total / $this->get('limit');
         
        if($listAllTranscription){
            $this->response( [
                'status' => 'SUCCESS',
                'message' => 'SUCCESS FETCHING DATA!',
                'payload' => $listAllTranscription,
                'limit' => $this->get('limit'),
                'offset' => $this->get('offset'),
                'like' => $this->get('like'),
                'total' => $total,
                'totalPages' => $totalPages
            ], 200 );
        }else{
            $this->response( [
                'status'=>'ERROR',
                'message' => 'ERROR ON FETCHING DATA!'
            ], 404 );
        }
     
    }
    public function listAllParticipantsByM_ID_get(){
        
        $join = [
            ['user_account_details', 'participants.UA_ID = user_account_details.UA_ID', 'LEFT'],
            ['meetings', 'participants.M_ID = meetings.M_ID', '']
        ];
        $where = [
            'participants.M_ID' => $this->get('M_ID'),
        ];
        $listAllParticipantsByM_ID = $this->Participants_model->list_all($where, $this->get('limit'), $this->get('offset'), null, $join, $params = ['like' => ['meetings.M_NAME' , $this->get('like')], true]);
		$total = $this->Participants_model->list_all($where, null, null, null, null, $params = ['return_count' => true]);
        $totalPages = $total / $this->get('limit');
        if($listAllParticipantsByM_ID){
            $this->response( [
                'status' => 'SUCCESS',
                'message' => 'SUCCESS FETCHING DATA!',
                'payload' => $listAllParticipantsByM_ID,
                'limit' => $this->get('limit'),
                'offset' => $this->get('offset'),
                'like' => $this->get('like'),
                'total' => $total,
                'totalPages' => $totalPages
            ], 200 );
        }else{
            $this->response( [
                'status'=>'ERROR',
                'message' => 'ERROR ON FETCHING DATA!'
            ], 404 );
        }
    }
    public function updateMeeting_post(){
		$payload = json_decode(file_get_contents('php://input'));
		if ($payload != null) {
            $data = array(
                'M_NAME' => $payload->M_NAME,
                'M_SCHEDULE_START' => $payload->M_SCHEDULE_START,
                'M_SCHEDULE_END' => $payload->M_SCHEDULE_END,
            );
            $where = [
                'M_ID' => $payload->M_ID,
            ];
            $updateMeeting = $this->Meetings_model->update($data, $where);

            if($updateMeeting){
                $this->response( [
                    'status' => 'SUCCESS',
                    'message' => 'SUCCESS UPDATING DATA!',
                ], 200 );
            }else{
                $this->response( [
                    'status'=>'ERROR',
                    'message' => 'ERROR ON UPDATING DATA!'
                ], 404 );
            }
        } else {
            $this->response( [
                'status'=>'ERROR',
				'message' => 'PLEASE CHECK YOUR DATA!'
            ], 404 );
		}
    }
}
