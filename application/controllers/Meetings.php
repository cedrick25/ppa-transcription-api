<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use chriskacerguis\RestServer\RestController;

class Meetings extends RestController {
	
	public function get_get(){
        $meetingId = $this->get('M_ID');

        if (isset($meetingId)) {
            $this->getByID($meetingId);
        } else {
            $this->getAll();
        }
	}

    public function getByID(){
		$decodedToken = $this->authorization_token->validateToken();
		$meetingId    = $this->get('M_ID');

		$meeting = $this->Meetings_model->get($meetingId);

		if($meeting){
			$this->response( [
				'status'  => 'SUCCESS',
				'message' => 'SUCCESS FETCHING DATA!',
				'payload' => $meeting
			], 200);
		}else{
			$this->response( [
				'status'  => 'ERROR',
				'message' => 'ERROR FETCHING'
			], 404);
		}
	}

    public function getAll() {
        $limit  = $this->get('limit')  ?? null;
        $offset = $this->get('offset') ?? null;
        $like   = $this->get('like')   ?? null;
		$join = [
			['user_accounts',        'meetings.UA_ID = user_accounts.UA_ID',        'LEFT'],
			['user_account_details', 'meetings.UA_ID = user_account_details.UA_ID', 'LEFT'],
		];
        
        $params = [
            'like'     => [
                ['meetings.M_NAME', $like],
                ['user_account_details.UAD_FNAME', $like, null, 'or'],
                ['user_account_details.UAD_LNAME', $like, null, 'or'],
            ],
            'group_by' => 'meetings.M_ID',
            'select'   => '
                meetings.M_ID,
                meetings.M_NAME,
                meetings.M_SCHEDULE_DATE,
                meetings.M_SCHEDULE_START,
                meetings.M_SCHEDULE_END,
                user_accounts.UA_ID,
                user_account_details.UAD_FNAME,
                user_account_details.UAD_LNAME,
            '
        ];

		$meetings   = $this->Meetings_model->list_all(null, $limit, $offset, null, $join, $params);
		$total      = $this->Meetings_model->list_all(null, null, null, null, $join, array_merge($params, ['return_count' => true]));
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
			], 400);
		}
    }

    public function create_post(){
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
            $data['M_CREATED_AT'] = date('Y-m-d H:i:sa');

            // Convert Dates to 24H format
            $data['M_SCHEDULE_START'] = date('H:i', strtotime($payload->M_SCHEDULE_START));
            $data['M_SCHEDULE_END']   = date('H:i', strtotime($payload->M_SCHEDULE_END));

            $startDateTime   = $data['M_SCHEDULE_DATE'] . ' ' . $data['M_SCHEDULE_START'];
            $currentDateTime = date('Y-m-d H:i');

            if($startDateTime >= $currentDateTime){

                if ($data['M_SCHEDULE_END'] > $data['M_SCHEDULE_START']) {
                    
                    $conflict = 0;
                    $whereStartBetween = [
                        'M_SCHEDULE_START <='   => date('H:i', strtotime($payload->M_SCHEDULE_START)),
                        'M_SCHEDULE_END >='     => date('H:i', strtotime($payload->M_SCHEDULE_START)),
                    ];
                    $checkConflictStartBetween = $this->Meetings_model->list_all($whereStartBetween);
                    
                    if($checkConflictStartBetween){
                        $conflict ++;
                        // $this->response( [
                        //     'status'  => 'SUCCESS',
                        //     'message' => 'CONFLICT SCHEDULE START!',
                        //     'payload' => $checkConflictStartBetween
                        // ], 200);
                    }

                    $whereEndBetween = [
                        'M_SCHEDULE_START <='   => date('H:i', strtotime($payload->M_SCHEDULE_END)),
                        'M_SCHEDULE_END >='     => date('H:i', strtotime($payload->M_SCHEDULE_END)),
                    ];
                    $checkConflictEndBetween = $this->Meetings_model->list_all($whereEndBetween);
                    
                    if($checkConflictEndBetween){
                        $conflict ++;
                        //     $this->response( [
                        //     'status'  => 'SUCCESS',
                        //     'message' => 'CONFLICT SCHEDULE END!',
                        //     'payload' => $checkConflictEndBetween
                        // ], 200);
                    }

                    $whereNotBetween = [
                        'M_SCHEDULE_START >='   => date('H:i', strtotime($payload->M_SCHEDULE_START)),
                        'M_SCHEDULE_END <='     => date('H:i', strtotime($payload->M_SCHEDULE_END)),
                    ];
                    $checkConflictNotBetween = $this->Meetings_model->list_all($whereNotBetween);
                    
                    if($checkConflictNotBetween){
                        $conflict ++;
                        // $this->response( [
                        //     'status'  => 'SUCCESS',
                        //     'message' => 'CONFLICT SCHEDULE NOT BETWEEN!',
                        //     'payload' => $checkConflictNotBetween
                        // ], 200);
                    }
                    // echo $conflict;
                    // exit();
                    if($conflict == 0){
                        $dataLogs = array(
                            'UL_UA_ID' => $userID,
                            'UL_DESCRIPTION' => "User created meeting",
                            'UL_CREATED_AT' => date('Y-m-d H:i:sa'),
                        );
                        $userLogs= $this->User_logs_model->create($dataLogs);

                        $meeting = $this->Meetings_model->create($data);
                        $this->response( [
                            'status'  => 'SUCCESS',
                            'message' => 'SUCCESS INSERTING DATA!',
                            'payload' => $meeting
                        ], 200 );
                    }else{
                        $this->response( [
                            'status'  =>'ERROR',
                            'message' => 'CONFLICT SCHEDULE!'
                        ], 400 );
                    }
                    
                } else {
                    $this->response( [
                        'status'  =>'ERROR',
                        'message' => 'SCHEDULE END MUST BE GREATER THAN TO SCHEDULE START!',
                    ], 400 );
                }

            } else {
                $this->response( [
                    'status'  =>'ERROR',
                    'message' => 'SCHEDULE START MUST BE GREATER THAN OR EQUAL TO CURRENT DATE!',
                    'conflict' => $startDateTime . ' ( Start ) | ' . $currentDateTime . ' ( Current Date )'
                ], 400 );
            }
        } else {
            $this->response( [
                'status'  => 'ERROR',
				'message' => 'PLEASE CHECK YOUR DATA!'
            ], 400 );
		}
    }

    public function join_get(){
		$decodedToken = $this->authorization_token->validateToken();
		$userIDFromToken = $decodedToken['data']->UA_ID;
        
        $where = [
            'M_ID'  => $this->get( 'M_ID' ),
            'UA_ID' => $userIDFromToken,
        ];
        $checkIfExist = $this->Participants_model->get($where);
        if (!$checkIfExist) {
            
            $data = array(
                'M_ID'          =>      $this->get( 'M_ID' ),
                'UA_ID'         =>      $userIDFromToken,
                'P_CREATED_AT'  =>      date('Y-m-d H:i:sa')
            );

            $joinMeeting = $this->Participants_model->create($data);

            if ($joinMeeting) {
                $data = array(
                    'UL_UA_ID' => $userIDFromToken,
                    'UL_DESCRIPTION' => "User joined meeting",
                    'UL_CREATED_AT' => date('Y-m-d H:i:sa'),
                );
                $userLogs= $this->User_logs_model->create($data);
				$this->response( [
                    'status'  => 'SUCCESS',
                    'message' => 'SUCCESS JOIN MEETING!'
				], 200 );
            }

        }else {
            $this->response( [
                'status'  => 'ERROR',
                'message' => 'USER ALREADY JOINED!',
            ], 400 );
        }
    }
    public function record_post(){
		$payload = json_decode(file_get_contents('php://input'));
        
		$decodedToken = $this->authorization_token->validateToken();
		$userIDFromToken = $decodedToken['data']->UA_ID;

		if ($payload != null) {
            $data = array(
                'M_ID' => $payload->M_ID,
                'UA_ID' => $userIDFromToken,
                'S_TRANSCRIPTION' => $payload->S_TRANSCRIPTION,
                'S_CREATED_AT' => date('Y-m-d H:i:sa')
            );
            $insertStatement = $this->Statements_model->create($data);
            if($insertStatement){

                $data = array(
                    'UL_UA_ID' => $userIDFromToken,
                    'UL_DESCRIPTION' => "Inserted transcription",
                    'UL_CREATED_AT' => date('Y-m-d H:i:sa'),
                );
                $userLogs= $this->User_logs_model->create($data);
                $this->response( [
                    'status'  => 'SUCCESS',
                    'message' => 'SUCCESS INSERTING DATA!',
                    'payload' => $insertStatement
                ], 200 );
            }else{
                $this->response( [
                    'status'=>'ERROR',
                    'message' => 'ERROR ON INSERTING DATA!'
                ], 400 );
            }
        } else {
            $this->response( [
                'status'=>'ERROR',
				'message' => 'PLEASE CHECK YOUR DATA!'
            ], 400 );
		}
    }

    public function statements_get(){
        $meetingId = $this->get('M_ID');

        if (isset($meetingId)) {
            $this->getStatementsByMeeetingID($meetingId);
        } else {
            // $this->getAllStatements();
        }
	}

    public function getStatementsByMeeetingID(){
        $limit      = $this->get('limit')  ?? null;
        $offset     = $this->get('offset') ?? null;
        $like       = $this->get('like')   ?? null;
        $date_start = $this->get('start')  ?? null;
        $date_end   = $this->get('end')    ?? null;

        $join = [
            ['user_account_details', 'statements.UA_ID = user_account_details.UA_ID', 'LEFT']
        ];
        if ($date_start == null && $date_end == null) {
            $where = [
                'statements.M_ID' => $this->get( 'M_ID' ),
            ];
        } else {
            $where = [
                'statements.M_ID' => $this->get( 'M_ID' ),
                // 'S_CREATED_AT >=' => date('H:i', strtotime($date_start)),
                // 'S_CREATED_AT <=' => date('H:i', strtotime($date_end))
            ];
        }
        // echo json_encode($where);
        // exit();
        $params = [
            'like'     => ['statements.S_TRANSCRIPTION', $like],
            'group_by' => 'statements.S_ID',
        ];
        
        $listAllTranscription = $this->Statements_model->list_all($where, $limit, $offset, 'statements.S_CREATED_AT DESC', $join, $params);
		$total = $this->Statements_model->list_all($where, null, null, null, null, $params = ['return_count' => true]);
        $totalPages = $limit ? ceil($total / $limit) : 1;
        if($listAllTranscription){
            $this->response( [
                'status'     =>     'SUCCESS',
                'message'    =>     'SUCCESS FETCHING DATA!',
                'payload'    =>     $listAllTranscription,
                'limit'      =>     $limit,
                'offset'     =>     $offset,
                'like'       =>     $like,
                'total'      =>     $total,
                'totalPages' =>     $totalPages
            ], 200 );
        }else{
            $this->response( [
                'status'=>'ERROR',
                'message' => 'ERROR ON FETCHING DATA!'
            ], 404 );
        }
        
    }


    public function myStatements(){
		$decodedToken    = $this->authorization_token->validateToken();
		$userIDFromToken = $decodedToken['data']->UA_ID;
        
        $limit  = $this->get('limit')  ?? null;
        $offset = $this->get('offset') ?? null;
        $like   = $this->get('like')   ?? null;

        $join = [
            ['user_account_details', 'statements.UA_ID = user_account_details.UA_ID', 'LEFT']
        ];
        $where = [
            'statements.M_ID'  => $this->get( 'M_ID' ),
            'statements.UA_ID' => $userIDFromToken,
        ];
        $params = [
            'like'     => ['statements.S_TRANSCRIPTION', $like],
            'group_by' => 'statements.S_ID',
        ];

        $listAllTranscription = $this->Statements_model->list_all($where, $limit, $offset, null, $join, $params);
		$total = $this->Statements_model->list_all($where, null, null, null, null, $params = ['return_count' => true]);
        $totalPages = $limit ? ceil($total / $limit) : 1;
         
        if($listAllTranscription){
            $this->response( [
                'status'     => 'SUCCESS',
                'message'    => 'SUCCESS FETCHING DATA!',
                'payload'    => $listAllTranscription,
                'limit'      => $limit,
                'offset'     => $offset,
                'like'       => $like,
                'total'      => $total,
                'totalPages' => $totalPages
            ], 200 );
        }else{
            $this->response( [
                'status'=>'ERROR',
                'message' => 'ERROR ON FETCHING DATA!'
            ], 404 );
        }
     
    }

    public function participants_get(){
        $meetingId = $this->get('M_ID');

        if (isset($meetingId)) {
            $this->getParticipantsByMeeetingID($meetingId);
        } else {
            // $this->getAllStatements();
        }
	}

    public function getParticipantsByMeeetingID(){
        
        $limit  = $this->get('limit')  ?? null;
        $offset = $this->get('offset') ?? null;
        $like   = $this->get('like')   ?? null;

        $join = [
            ['user_account_details', 'participants.UA_ID = user_account_details.UA_ID', 'LEFT'],
            ['meetings', 'participants.M_ID = meetings.M_ID', 'LEFT']
        ];
        $where = [
            'participants.M_ID' => $this->get('M_ID'),
        ];
        $params = [
            'like'     => ['meetings.M_NAME', $like],
            'group_by' => 'participants.UA_ID',
        ];
        
        $listAllParticipantsByM_ID = $this->Participants_model->list_all($where, $limit, $offset, null, $join, $params);
		$total = $this->Participants_model->list_all($where, null, null, null, null, $params = ['return_count' => true]);
        $totalPages = $limit ? ceil($total / $limit) : 1;

        if($listAllParticipantsByM_ID){
            $this->response( [
                'status'     => 'SUCCESS',
                'message'    => 'SUCCESS FETCHING DATA!',
                'payload'    => $listAllParticipantsByM_ID,
                'limit'      => $limit,
                'offset'     => $offset,
                'like'       => $like,
                'total'      => $total,
                'totalPages' => $totalPages
            ], 200 );
        }else{
            $this->response( [
                'status'  =>'ERROR',
                'message' => 'ERROR ON FETCHING DATA!'
            ], 404 );
        }
    }

    public function updateTranscription_post(){
		$decodedToken = $this->authorization_token->validateToken();
		$userIDFromToken = $decodedToken['data']->UA_ID;
		$payload = json_decode(file_get_contents('php://input'));
        if ($payload != null) {
            
            $data = array(
                'S_TRANSCRIPTION' => $payload->S_TRANSCRIPTION
            );
            $where = [
                'S_ID' => $payload->S_ID
            ];
            $userLogsGet = $this->Statements_model->get($where);
            $updateTranscription = $this->Statements_model->update($data, $where);
            if($updateTranscription){
                $userlogsData = array(
                    'UL_UA_ID' => $userIDFromToken,
                    'UL_DESCRIPTION' => "User updated transcription",
                    'OLD_VALUES' => $userLogsGet['S_TRANSCRIPTION'],
                    'NEW_VALUES' => $payload->S_TRANSCRIPTION,
                    'UL_CREATED_AT' => date('Y-m-d H:i:sa'),
                );
                $userLogs= $this->User_logs_model->create($userlogsData);

                $this->response( [
                    'status'  => 'Success',
                    'message' => 'Success updating data!',
                ], 200 );
            }else{
                $this->response( [
                    'status'  => 'Error',
                    'message' => 'Error updating data!'
                ], 404 );
            }     
        } else {
            $this->response( [
                'status'  => 'Error',
				'message' => 'Please check your data!'
            ], 404 );
		}
    }

    public function update_post(){
		$payload = json_decode(file_get_contents('php://input'));
		if ($payload != null) {
            
            $data   = (array) $payload;
            $config = [
                [
                    'field' => 'M_ID',
                    'label' => 'Meeting ID',
                    'rules' => 'required',
                ],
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
            $data['M_CREATED_AT'] = date('Y-m-d H:i:sa');

            // Convert Dates to 24H format
            $data['M_SCHEDULE_START'] = date('H:i', strtotime($payload->M_SCHEDULE_START));
            $data['M_SCHEDULE_END']   = date('H:i', strtotime($payload->M_SCHEDULE_END));

            $startDateTime   = $data['M_SCHEDULE_DATE'] . ' ' . $data['M_SCHEDULE_START'];
            $currentDateTime = date('Y-m-d H:i');

            if($startDateTime >= $currentDateTime){

                if ($data['M_SCHEDULE_END'] > $data['M_SCHEDULE_START']) {
                    $dataClear = array(
                        'M_SCHEDULE_START' 	 => "",
                        'M_SCHEDULE_END' 	 => "",
                    );
                    $where = [
                        'M_ID' => $payload->M_ID
                    ];
                    $userLogsGet = $this->Meetings_model->get($where);
                    $clearMeetingSched = $this->Meetings_model->update($dataClear, $where);

                    $conflict = 0;
                    $whereStartBetween = [
                        'M_SCHEDULE_START <='   => date('H:i', strtotime($payload->M_SCHEDULE_START)),
                        'M_SCHEDULE_END >='     => date('H:i', strtotime($payload->M_SCHEDULE_START)),
                    ];
                    $checkConflictStartBetween = $this->Meetings_model->list_all($whereStartBetween);
                    if($checkConflictStartBetween){
                        $conflict ++;
                    }

                    $whereEndBetween = [
                        'M_SCHEDULE_START <='   => date('H:i', strtotime($payload->M_SCHEDULE_END)),
                        'M_SCHEDULE_END >='     => date('H:i', strtotime($payload->M_SCHEDULE_END)),
                    ];
                    $checkConflictEndBetween = $this->Meetings_model->list_all($whereEndBetween);
                    if($checkConflictEndBetween){
                        $conflict ++;
                    }

                    $whereNotBetween = [
                        'M_SCHEDULE_START >='   => date('H:i', strtotime($payload->M_SCHEDULE_START)),
                        'M_SCHEDULE_END <='     => date('H:i', strtotime($payload->M_SCHEDULE_END)),
                    ];
                    $checkConflictNotBetween = $this->Meetings_model->list_all($whereNotBetween);
                    if($checkConflictNotBetween){
                        $conflict ++;
                    }

                    if($conflict == 0){
                        $userlogsData = array(
                            'UL_UA_ID' => $userID,
                            'UL_DESCRIPTION' => "User updated meeting",
                            'OLD_VALUES' => $userLogsGet['M_NAME']. " | " .$userLogsGet['M_SCHEDULE_DATE']. " | " .$userLogsGet['M_SCHEDULE_START']. " | " .$userLogsGet['M_SCHEDULE_END'],
                            'NEW_VALUES' => $payload->M_NAME. " | " .$payload->M_SCHEDULE_DATE. " | " .date('H:i', strtotime($payload->M_SCHEDULE_START)). " | " .date('H:i', strtotime($payload->M_SCHEDULE_END)),
                            'UL_CREATED_AT' => date('Y-m-d H:i:sa'),
                        );
                        $userLogs= $this->User_logs_model->create($userlogsData);

                        $updateMeeting = $this->Meetings_model->update($data, $where);
                        $this->response( [
                            'status'  => 'Success',
                            'message' => 'Success updating data!',
                        ], 200 );
                    }else{
                        $this->response( [
                            'status'  =>'Error',
                            'message' => 'Conflict Schedule!'
                        ], 400 );
                    }
                    
                } else {
                    $this->response( [
                        'status'  =>'ERROR',
                        'message' => 'SCHEDULE END MUST BE GREATER THAN TO SCHEDULE START!',
                    ], 400 );
                }

            } else {
                $this->response( [
                    'status'  =>'ERROR',
                    'message' => 'SCHEDULE START MUST BE GREATER THAN OR EQUAL TO CURRENT DATE!',
                    'conflict' => $startDateTime . ' ( Start ) | ' . $currentDateTime . ' ( Current Date )'
                ], 400 );
            }


            
        } else {
            $this->response( [
                'status'=>'ERROR',
				'message' => 'PLEASE CHECK YOUR DATA!'
            ], 404 );
		}
    }
}
