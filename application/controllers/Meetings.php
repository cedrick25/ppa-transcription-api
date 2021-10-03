<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use chriskacerguis\RestServer\RestController;

class Meetings extends RestController {
	
	public function get_get() {
        $meetingId = $this->get('meeting_id');

        if (isset($meetingId)) {
            $this->getByID($meetingId);
        } else {
            $this->getAll();
        }
	}

    public function getByID($meetingId) {
        $where = [
			'meetings.meeting_id' => $meetingId,
			'meetings.deleted_at' => null,
		];

		$meeting = $this->Meetings_model->get($where);

		if ($meeting) {
            $meeting['minutes'] = $this->Minutes_model->get(['meeting_id' => $meetingId]);

            $cond = ['meeting_id' => $meetingId, 'topics.deleted_at' => null];

            $meeting['minutes']['topics']    = $this->Topics_model->list_all($cond);

            $join  = [
                ['user_details',  'participants.user_account_id = user_details.user_account_id',  'LEFT'],
                ['user_accounts', 'participants.user_account_id = user_accounts.user_account_id', 'LEFT'],
                ['field_office',  'field_office.ID = user_accounts.field_office_id',              'LEFT'],
                ['system_codes',  'system_codes.ID = field_office.REGION',                        'LEFT'],
                ['position',      'position.position_id = user_accounts.position_id',             'LEFT'],
            ];

            $params = [
                'select' => '
                    CONCAT(user_details.first_name, " ", user_details.middle_name, " ", user_details.last_name) as name,
                    system_codes.VALUE_ as region_name,
                    position.position_name as position_name,
                ',
                'group_by' => 'participants.user_account_id',
            ];

            $cond =  ['participants.meeting_id' => $meetingId, 'user_accounts.deleted_at' => null];
            
            $meeting['minutes']['participants']   = $this->Participants_model->list_all($cond, null, null, 'system_codes.ID', $join, $params);

            $join  = [
                ['user_details',  'moderators.user_account_id = user_details.user_account_id',  'LEFT'],
                ['user_accounts', 'moderators.user_account_id = user_accounts.user_account_id', 'LEFT'],
                ['position',      'position.position_id = user_accounts.position_id',           'LEFT'],
            ];

            $params = [
                'select' => '
                    moderators.user_account_id as value,
                    CONCAT(user_details.first_name, " ", user_details.middle_name, " ", user_details.last_name) as name,
                    position.position_name as position_name,
                ',
                'group_by' => 'moderators.moderator_id',
            ];

            $cond =  ['meeting_id' => $meetingId, 'moderators.deleted_at' => null];
            
            $meeting['minutes']['authors']   = $this->Moderators_model->list_all(array_merge($cond, ['moderator_type' => 'AUTHOR']), null, null, null, $join, $params);
            $meeting['minutes']['reviewers'] = $this->Moderators_model->list_all(array_merge($cond, ['moderator_type' => 'REVIEWER']), null, null, null, $join, $params);
            $meeting['minutes']['approvers'] = $this->Moderators_model->list_all(array_merge($cond, ['moderator_type' => 'APPROVER']), null, null, null, $join, $params);

			$this->response([
				'status'  => 'SUCCESS',
				'message' => 'Success fetching data!',
				'payload' => $meeting
			], 200);
		} else {
			$this->response([
				'status'  => 'ERROR',
				'message' => 'Error fetching'
			], 404);
		}
	}

    public function getAll() {
        $limit  = $this->get('limit')  ?? null;
        $offset = $this->get('offset') ?? null;
        $like   = $this->get('like')   ?? null;
        $status = $this->get('status') ?? 'open';

		$join = [
			['user_accounts', 'meetings.user_account_id = user_accounts.user_account_id', 'LEFT'],
			['user_details',  'meetings.user_account_id = user_details.user_account_id',  'LEFT'],
		];

        $where = [
            'open'   => [
                'meetings.closed_at'    => null,
                'meetings.deleted_at'   => null,
            ],
            'closed' => [
                'meetings.closed_at !=' => null,
                'meetings.deleted_at'   => null,
            ],
        ];
        
        $params = [
            'like'     => [
                ['meetings.meeting_name',   $like],
                ['user_details.first_name', $like, null, 'or'],
                ['user_details.last_name',  $like, null, 'or'],
            ],
            'group_by' => 'meetings.meeting_id',
            'select'   => '
                meetings.meeting_id,
                meetings.meeting_name,
                meetings.schedule_date,
                meetings.schedule_start,
                meetings.schedule_end,
                user_accounts.user_account_id,
                user_details.first_name,
                user_details.last_name,
                meetings.closed_at,
            '
        ];

		$meetings = $this->Meetings_model->list_all($where[$status], $limit, $offset, 'meetings.schedule_date, meetings.schedule_start', $join, $params);
		$total = [
            'open'   => $this->Meetings_model->list_all($where['open'], null, null, null, $join, array_merge($params, ['return_count' => true])),
		    'closed' => $this->Meetings_model->list_all($where['closed'], null, null, null, $join, array_merge($params, ['return_count' => true])),
        ];
        
        $totalPages = $limit ? ceil($total[$status] / $limit) : 1;

        // if ($meetings) {
			$this->response([
				'status'     => 'SUCCESS',
				'message'    => 'Success fetching data',
				'payload'    => $meetings,
                'total'      => $total[$status],
                'counters'   => $total,
                'totalPages' => $totalPages,
                'limit'      => $limit,
                'offset'     => $offset,
                'like'       => $like,
			], 200);
		// }
        // else {
		// 	$this->response([
		// 		'status'  => 'ERROR',
		// 		'message' => 'Error fetching',
		// 	], 400);
		// }
    }

    public function create_post() {
		$payload = json_decode(file_get_contents('php://input'));

		if ($payload != null) {
            $data   = (array) $payload;
            $config = [
                [
                    'field' => 'meeting_name',
                    'label' => 'Meeting Name',
                    'rules' => 'trim|required|min_length[3]',
                ],
                [
                    'field' => 'schedule_date',
                    'label' => 'Meeting Schedule Date',
                    'rules' => 'trim|required',
                ],
                [
                    'field' => 'schedule_start',
                    'label' => 'Meeting Start Time',
                    'rules' => 'trim|required',
                ],
                [
                    'field' => 'schedule_end',
                    'label' => 'Meeting End Time',
                    'rules' => 'trim|required',
                ],
                [
                    'field' => 'meeting_password',
                    'label' => 'Password',
                    'rules' => 'trim',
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
            
            $data['user_account_id'] = $userID;
            $data['created_at'] = date('Y-m-d H:i:sa');

            // Convert Dates to 24H format
            $data['schedule_start'] = date('H:i', strtotime($payload->schedule_start));
            $data['schedule_end']   = date('H:i', strtotime($payload->schedule_end));

            $startDateTime   = $data['schedule_date'] . ' ' . $data['schedule_start'];
            $currentDateTime = date('Y-m-d H:i');

            if($startDateTime >= $currentDateTime){

                if ($data['schedule_end'] > $data['schedule_start']) {
                    
                    $conflict = 0;
                    $whereStartBetween = [
                        'schedule_date'       => $data['schedule_date'],
                        'schedule_start <='   => date('H:i', strtotime($payload->schedule_start)),
                        'schedule_end >='     => date('H:i', strtotime($payload->schedule_start)),
                    ];
                    $checkConflictStartBetween = $this->Meetings_model->list_all($whereStartBetween);
                    
                    if($checkConflictStartBetween){
                        $conflict ++;
                    }

                    $whereEndBetween = [
                        'schedule_date'       => $data['schedule_date'],
                        'schedule_start <='   => date('H:i', strtotime($payload->schedule_end)),
                        'schedule_end >='     => date('H:i', strtotime($payload->schedule_end)),
                    ];
                    $checkConflictEndBetween = $this->Meetings_model->list_all($whereEndBetween);
                    
                    if($checkConflictEndBetween){
                        $conflict ++;
                    }

                    $whereNotBetween = [
                        'schedule_date'       => $data['schedule_date'],
                        'schedule_start >='   => date('H:i', strtotime($payload->schedule_start)),
                        'schedule_end <='     => date('H:i', strtotime($payload->schedule_end)),
                    ];
                    $checkConflictNotBetween = $this->Meetings_model->list_all($whereNotBetween);
                    
                    if ($checkConflictNotBetween) {
                        $conflict ++;
                    }

                    if ($conflict == 0) {
                        // Remove recipients from meeting data
                        unset($data['recipients']);

                        $meeting = $this->Meetings_model->create($data, true);

                        if ($meeting) {
                            $recipients    = $payload->recipients;
                            $notifications = [];

                            foreach($recipients as $r) {
                                $notifications[] = [
                                    'meeting_id'               => $meeting['meeting_id'],
                                    'sender_id'                => $userID,
                                    'recipient_id'             => $r->value,
                                    'notification_title'       => 'invited you to join',
                                    'notification_description' => 'You have been invited to join this meeting. The password is <strong>' . $data['meeting_password'] . '</strong>',
                                ];
                                
                                $join  = [
                                    ['user_details', 'user_accounts.user_account_id = user_details.user_account_id', 'LEFT'],
                                ];
                                $where = [
                                    'user_accounts.user_account_id' => $userID,
                                ];
                                $user = $this->User_accounts_model->get($where, null, $join);

                                $join  = [
                                    ['user_details', 'user_accounts.user_account_id = user_details.user_account_id', 'LEFT'],
                                ];
                                $where = [
                                    'user_accounts.user_account_id' => $r->value,
                                ];
                                $recipient = $this->User_accounts_model->get($where, null, $join);

                                $firstnameU  =   $user['first_name'];
                                $lastnameU   =   $user['last_name'];
                                $fullnameU   =   $firstnameU .' '. $lastnameU;

                                $firstname  =   $recipient['first_name'];
                                $lastname   =   $recipient['last_name'];
                                $fullname   =   $firstname .' '. $lastname;


                                $message = 'Hi ' .$fullname.',You have been invited to join this meeting. The password is <strong>' . $data['meeting_password'] . '</strong>';
                                $message_TO = $recipient['email_address'];
                                $subject = $fullnameU. ' invited you to join ' . $data['meeting_name'];

                                $email_config = Array(
                                    'protocol'  => 'smtp',
                                    'smtp_host' => '192.168.1.237',
                                    'smtp_port' => '587',
                                    'smtp_user' => 'notification@probation.gov.ph',
                                    'smtp_from_name' => 'PPA Notification',
                                    'smtp_pass' => 'n0ticePPA1',
                                    'mailtype'  => 'html',
                                    'charset' => 'utf-8',
                                    'starttls'  => true,
                                    'newline'   => "\r\n"
                                );

                                $this->load->library('email', $email_config);
                                $this->email->clear();
                                $this->email->from($email_config['smtp_user'], $email_config['smtp_from_name']);
                                $this->email->to($message_TO);
                                $this->email->cc('');
                                $this->email->bcc('');
                                $this->email->subject($subject);
                    
                                $this->email->message($message);
                                $this->email->send();
                                // echo $this->email->print_debugger();
                                
                            }
                            if (!empty($notifications)) {
                                $this->Notifications_model->batch_insert($notifications);
                            }

                            // insert into logs
                            $dataLogs = array(
                                'user_account_id' => $userID,
                                'user_log_description' => "User created meeting",
                                'created_at' => date('Y-m-d H:i:sa'),
                            );
                            $userLogs = $this->User_logs_model->create($dataLogs);

                            $this->response([
                                'status'  => 'SUCCESS',
                                'message' => 'Success inserting data!',
                                'payload' => $meeting,
                            ], 200);
                        }
                    } else {
                        $this->response([
                            'status'  => 'ERROR',
                            'message' => 'Conflict schedule!'
                        ], 400);
                    }
                    
                } else {
                    $this->response([
                        'status'  => 'ERROR',
                        'message' => 'Schedule end must be greater than to schedule start!',
                    ], 400);
                }

            } else {
                $this->response([
                    'status'  => 'Error ',
                    'message' => 'Schedule start must be greater than or equal to current date!',
                    'conflict' => $startDateTime . ' ( Start ) | ' . $currentDateTime . ' ( Current Date )'
                ], 400);
            }
        } else {
            $this->response([
                'status'  => 'ERROR',
				'message' => 'Please check your data!'
            ], 400);
		}
    }

    public function update_post() 
    {
		$payload = json_decode(file_get_contents('php://input'));

		if ($payload != null) {
            
            $data   = (array) $payload;
            $config = [
                [
                    'field' => 'meeting_id',
                    'label' => 'Meeting ID',
                    'rules' => 'required',
                ],
                [
                    'field' => 'meeting_name',
                    'label' => 'Meeting Name',
                    'rules' => 'required|min_length[3]',
                ],
                [
                    'field' => 'schedule_date',
                    'label' => 'Meeting Schedule Date',
                    'rules' => 'trim',
                ],
                [
                    'field' => 'schedule_start',
                    'label' => 'Meeting Start Time',
                    'rules' => 'trim',
                ],
                [
                    'field' => 'schedule_end',
                    'label' => 'Meeting End Time',
                    'rules' => 'trim',
                ],
                [
                    'field' => 'meeting_password',
                    'label' => 'Password',
                    'rules' => 'trim',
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
            
            $data['user_account_id'] = $userID;
            $data['updated_at'] = date('Y-m-d H:i:sa');

            if (isset($data['schedule_date'])) {
                // Convert Dates to 24H format
                $data['schedule_start'] = date('H:i', strtotime($payload->schedule_start));
                $data['schedule_end']   = date('H:i', strtotime($payload->schedule_end));

                $startDateTime   = $data['schedule_date'] . ' ' . $data['schedule_start'];
                $currentDateTime = date('Y-m-d H:i');

                if($startDateTime >= $currentDateTime){

                    if ($data['schedule_end'] > $data['schedule_start']) {
                        $dataClear = array(
                            'schedule_start' => '',
                            'schedule_end' 	 => '',
                        );
                        $where = [
                            'meeting_id' => $payload->meeting_id
                        ];
                        $clearMeetingSched = $this->Meetings_model->update($dataClear, $where);

                        $conflict = 0;
                        $whereStartBetween = [
                            'schedule_date'     => $data['schedule_date'],
                            'schedule_start <=' => date('H:i', strtotime($payload->schedule_start)),
                            'schedule_end >='   => date('H:i', strtotime($payload->schedule_start)),
                        ];
                        $checkConflictStartBetween = $this->Meetings_model->list_all($whereStartBetween);
                        if($checkConflictStartBetween){
                            $conflict ++;
                        }

                        $whereEndBetween = [
                            'schedule_date'     => $data['schedule_date'],
                            'schedule_start <=' => date('H:i', strtotime($payload->schedule_end)),
                            'schedule_end >='   => date('H:i', strtotime($payload->schedule_end)),
                        ];
                        $checkConflictEndBetween = $this->Meetings_model->list_all($whereEndBetween);
                        if($checkConflictEndBetween){
                            $conflict ++;
                        }

                        $whereNotBetween = [
                            'schedule_date'     => $data['schedule_date'],
                            'schedule_start >=' => date('H:i', strtotime($payload->schedule_start)),
                            'schedule_end <='   => date('H:i', strtotime($payload->schedule_end)),
                        ];
                        $checkConflictNotBetween = $this->Meetings_model->list_all($whereNotBetween);
                        if($checkConflictNotBetween){
                            $conflict ++;
                        }

                        if ($conflict > 0) {
                            $this->response( [
                                'status'  => 'ERROR',
                                'message' => 'Conflict Schedule!'
                            ], 400);
                        }
                    } else {
                        $this->response([
                            'status'  => 'ERROR',
                            'message' => 'Schedule end must be greater than to schedule start!',
                        ], 400 );
                    }
                } else {
                    $this->response([
                        'status'   => 'ERROR',
                        'message'  => 'Schedule start must be greater than or equal to current date!',
                        'conflict' => $startDateTime . ' ( Start ) | ' . $currentDateTime . ' ( Current Date )'
                    ], 400);
                }
            }

            $meeting = $this->Meetings_model->get($data['meeting_id']);

            $userlogsData = [
                'user_account_id'      => $userID,
                'user_log_description' => 'User updated meeting',
                'created_at'           => date('Y-m-d H:i:sa'),
                'old_values'           => json_encode($meeting),
                'new_values'           => json_encode($data),
            ];
            $userLogs = $this->User_logs_model->create($userlogsData);

            // Remove recipients from meeting data
            unset($data['recipients'], $data['user_account_id']);

            $updateMeeting = $this->Meetings_model->update($data, $data['meeting_id']);

            if ($updateMeeting) {
                $recipients    = $payload->recipients;
                $notifications = [];

                foreach($recipients as $r) {
                    $notifications[] = [
                        'meeting_id'               => $payload->meeting_id,
                        'sender_id'                => $userID,
                        'recipient_id'             => $r->value,
                        'notification_title'       => 'invited you to join',
                        'notification_description' => 'You have been invited to join this meeting. The password is <strong>' . $data['meeting_password'] . '</strong>',
                    ];
                }

                if (!empty($notifications)) {
                    $this->Notifications_model->batch_insert($notifications);
                }
            }

            $this->response( [
                'status'  => 'SUCCESS',
                'message' => 'Success updating data!',
            ], 200 );
        } else {
            $this->response( [
                'status'  => 'ERROR',
				'message' => 'Please check your data!'
            ], 404);
		}
    }

    public function join_get(){
		$decodedToken = $this->authorization_token->validateToken();
		$userIDFromToken = $decodedToken['data']->user_account_id;
        
        $where = [
            'meeting_id'  => $this->get( 'meeting_id' ),
            'user_account_id' => $userIDFromToken,
        ];
        $checkIfExist = $this->Participants_model->get($where);
        if (!$checkIfExist) {
            
            $data = array(
                'meeting_id'        =>      $this->get( 'meeting_id' ),
                'user_account_id'   =>      $userIDFromToken,
                'created_at'        =>      date('Y-m-d H:i:sa')
            );

            $joinMeeting = $this->Participants_model->create($data);

            if ($joinMeeting) {
                $data = array(
                    'user_account_id' => $userIDFromToken,
                    'user_log_description' => "User joined meeting",
                    'created_at' => date('Y-m-d H:i:sa'),
                );
                $userLogs= $this->User_logs_model->create($data);
				$this->response( [
                    'status'  => 'SUCCESS',
                    'message' => 'Success join meeting!'
				], 200 );
            }

        }else {
            $this->response( [
                'status'  => 'ERROR',
                'message' => 'User already joined!',
            ], 400 );
        }
    }

    public function record_post(){
		$payload = json_decode(file_get_contents('php://input'));
        
		$decodedToken = $this->authorization_token->validateToken();
		$userIDFromToken = $decodedToken['data']->user_account_id;

		if ($payload != null) {
            $data = array(
                'meeting_id'      => $payload->meeting_id,
                'user_account_id' => $userIDFromToken,
                'transcription'   => $payload->transcription,
                'version'         => 'ORIGINAL',
            );
            $insertStatement = $this->Statements_model->create($data);
            if($insertStatement){

                $data = array(
                    'user_account_id' => $userIDFromToken,
                    'user_log_description' => "Inserted transcription",
                    'created_at' => date('Y-m-d H:i:sa'),
                );
                $userLogs= $this->User_logs_model->create($data);
                $this->response( [
                    'status'  => 'SUCCESS',
                    'message' => 'Success inserting data!',
                    'payload' => $insertStatement
                ], 200 );
            }else{
                $this->response( [
                    'status'=>'ERROR',
                    'message' => 'Error on inserting data!'
                ], 400 );
            }
        } else {
            $this->response( [
                'status'=>'ERROR',
				'message' => 'Please check your data!'
            ], 400 );
		}
    }

    public function statements_get(){
        $meetingId = $this->get('meeting_id');

        if (isset($meetingId)) {
            $this->getStatementsByMeeetingID($meetingId);
        } else {
            // $this->getAllStatements();
        }
	}

    public function getStatementsByMeeetingID(){
        $limit      = $this->get('limit')   ?? null;
        $offset     = $this->get('offset')  ?? null;
        $like       = $this->get('like')    ?? null;
        $date_start = $this->get('start')   ?? null;
        $date_end   = $this->get('end')     ?? null;
        $version    = $this->get('version') ?? 'ORIGINAL';

        $join = [
            ['user_details', 'statements.user_account_id = user_details.user_account_id', 'LEFT']
        ];

        $where = [
            'version'    => $version,
            'deleted_at' => null,
            'statements.meeting_id' => $this->get('meeting_id'),
        ];

        // if ($date_start == null && $date_end == null) {
        //     $where = [
        //         'statements.meeting_id' => $this->get( 'meeting_id' ),
        //     ];
        // } else {
        //     $where = [
        //         'statements.meeting_id' => $this->get( 'meeting_id' ),
        //         // 'created_at >=' => date('H:i', strtotime($date_start)),
        //         // 'created_at <=' => date('H:i', strtotime($date_end))
        //     ];
        // }
        // echo json_encode($where);
        // exit();
        $params = [
            'like'     => ['statements.transcription', $like],
            'group_by' => 'statements.statement_id',
            'select'   => '
                statements.statement_id,
                user_details.first_name,
                user_details.last_name,
                statements.transcription,
                statements.created_at,
            ',
        ];
        
        $listAllTranscription = $this->Statements_model->list_all($where, $limit, $offset, 'statements.created_at DESC', $join, $params);
		$total = $this->Statements_model->list_all($where, null, null, null, $join, array_merge($params, ['return_count' => true]));
        $totalPages = $limit ? ceil($total / $limit) : 1;
        if($listAllTranscription){
            $this->response( [
                'status'     =>     'SUCCESS',
                'message'    =>     'Success fetching data!',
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
                'message' => 'Error on fetching data!'
            ], 404 );
        }
        
    }

    public function myStatements(){
		$decodedToken    = $this->authorization_token->validateToken();
		$userIDFromToken = $decodedToken['data']->user_account_id;
        
        $limit  = $this->get('limit')  ?? null;
        $offset = $this->get('offset') ?? null;
        $like   = $this->get('like')   ?? null;

        $join = [
            ['user_details', 'statements.user_account_id = user_details.user_account_id', 'LEFT']
        ];
        $where = [
            'statements.meeting_id'  => $this->get( 'meeting_id' ),
            'statements.user_account_id' => $userIDFromToken,
        ];
        $params = [
            'like'     => ['statements.transcription', $like],
            'group_by' => 'statements.statement_id',
        ];

        $listAllTranscription = $this->Statements_model->list_all($where, $limit, $offset, null, $join, $params);
		$total = $this->Statements_model->list_all($where, null, null, null, null, array_merge($params, ['return_count' => true]));
        $totalPages = $limit ? ceil($total / $limit) : 1;
         
        if($listAllTranscription){
            $this->response( [
                'status'     =>     'SUCCESS',
                'message'    =>     'Success fetching data!',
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
                'message' => 'Error fetching data!'
            ], 404 );
        }
     
    }

    public function participants_get(){
        $meetingId = $this->get('meeting_id');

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
            ['user_details', 'participants.user_account_id = user_details.user_account_id', 'LEFT'],
            ['meetings',     'participants.meeting_id = meetings.meeting_id', 'LEFT']
        ];
        $where = [
            'participants.meeting_id' => $this->get('meeting_id'),
        ];
        $params = [
            'like'     => ['meetings.meeting_name', $like],
            'group_by' => 'participants.user_account_id',
            'select'   => '
                user_details.first_name,
                user_details.last_name,
            '
        ];
        
        $listAllParticipantsBymeeting_id = $this->Participants_model->list_all($where, $limit, $offset, null, $join, $params);
		$total = $this->Participants_model->list_all($where, null, null, null, $join, array_merge($params, ['return_count' => true]));
        $totalPages = $limit ? ceil($total / $limit) : 1;

        if($listAllParticipantsBymeeting_id){
            $this->response( [
                'status'     => 'SUCCESS',
                'message'    => 'Success fetching data!',
                'payload'    => $listAllParticipantsBymeeting_id,
                'limit'      => $limit,
                'offset'     => $offset,
                'like'       => $like,
                'total'      => $total,
                'totalPages' => $totalPages
            ], 200 );
        }else{
            $this->response( [
                'status'  =>'ERROR',
                'message' => 'Error on fetching data!'
            ], 404 );
        }
    }

    public function updateTranscription_post()
    {
		$decodedToken = $this->authorization_token->validateToken();
		$userIDFromToken = $decodedToken['data']->user_account_id;
		$payload = json_decode(file_get_contents('php://input'));
        if ($payload != null) {
            
            $data = array(
                'transcription' => $payload->transcription
            );
            $where = [
                'statement_id' => $payload->statement_id
            ];
            $userLogsGet = $this->Statements_model->get($where);
            $updateTranscription = $this->Statements_model->update($data, $where);
            if($updateTranscription){
                $userlogsData = array(
                    'user_account_id' => $userIDFromToken,
                    'user_log_description' => "User updated transcription",
                    'old_values' => $userLogsGet['transcription'],
                    'new_values' => $payload->transcription,
                    'created_at' => date('Y-m-d H:i:sa'),
                );
                $userLogs= $this->User_logs_model->create($userlogsData);

                $this->response([
                    'status'  => 'SUCCESS',
                    'message' => 'Success updating data!',
                ], 200);
            }else{
                $this->response([
                    'status'  => 'ERROR',
                    'message' => 'Error updating data!'
                ], 404);
            }     
        } else {
            $this->response([
                'status'  => 'ERROR',
				'message' => 'Please check your data!'
            ], 404);
		}
    }

    public function deleteTranscription_post()
    {
		$token   = $this->authorization_token->validateToken();
		$userID  = $token['data']->user_account_id;
		$payload = json_decode(file_get_contents('php://input'));

        if ($payload != null) {
            $data  = ['deleted_at' => date('Y-m-d H:i:sa')];
            $where = ['statement_id' => $payload->statement_id];

            $userLogsGet = $this->Statements_model->get($where);
            $updateTranscription = $this->Statements_model->update($data, $where);
            
            if($updateTranscription){
                $userlogsData = array(
                    'user_account_id' => $userID,
                    'user_log_description' => "User deleted transcription",
                    'old_values' => $userLogsGet['transcription'],
                    'new_values' => $payload->statement_id,
                    'created_at' => date('Y-m-d H:i:sa'),
                );
                $userLogs= $this->User_logs_model->create($userlogsData);

                $this->response([
                    'status'  => 'SUCCESS',
                    'message' => 'Success updating data!',
                ], 200);
            }else{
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

    public function delete_post()
    {
		$token   = $this->authorization_token->validateToken();
		$userID  = $token['data']->user_account_id;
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

            if (!$this->form_validation->run()) {
                $this->response([
                    'status'  => 'ERROR',
                    'message' => validation_errors(),
                    'errors'  => $this->form_validation->error_array()
                ], 400);
            }

            $delete = $this->Meetings_model->update(['deleted_at' => date('Y-m-d H:i:sa')], $data['meeting_id']);
            
            if ($delete) {
                $userlogsData = array(
                    'user_account_id'      => $userID,
                    'user_log_description' => "User deleted a meeting",
                    'old_values'           => $data['meeting_id'],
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

    public function close_post()
    {
		$token   = $this->authorization_token->validateToken();
		$userID  = $token['data']->user_account_id;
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

            if (!$this->form_validation->run()) {
                $this->response([
                    'status'  => 'ERROR',
                    'message' => validation_errors(),
                    'errors'  => $this->form_validation->error_array()
                ], 400);
            }

            $delete = $this->Meetings_model->update(['closed_at' => date('Y-m-d H:i:sa')], $data['meeting_id']);
            
            if ($delete) {
                $userlogsData = array(
                    'user_account_id'      => $userID,
                    'user_log_description' => "User closed a meeting",
                    'old_values'           => $data['meeting_id'],
                    'created_at'           => date('Y-m-d H:i:sa'),
                );
                $userLogs = $this->User_logs_model->create($userlogsData);
                
                // Clone ORIGINAL statements
                $where = [
                    'version'    => 'ORIGINAL',
                    'deleted_at' => null,
                    'statements.meeting_id' => $data['meeting_id'],
                ];

                $params = [
                    'select'   => '
                        meeting_id,
                        user_account_id,
                        transcription,
                        created_at,
                    ',
                ];
                
                $statements = $this->Statements_model->list_all($where, null, null, null, null, $params);

                if ($statements) {
                    $data = [];

                    foreach ($statements as $s) {
                        $data[] = [
                            'meeting_id'      => $s->meeting_id,
                            'user_account_id' => $s->user_account_id,
                            'transcription'   => $s->transcription,
                            'created_at'      => $s->created_at, // retain original created_at
                            'version'         => 'EDITED',
                        ];
                    }

                    $this->Statements_model->batch_insert($data);
                }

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
