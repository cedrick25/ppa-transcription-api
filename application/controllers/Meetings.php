<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Meetings extends MY_Controller {
	function __construct() {
        parent::__construct();
       	$this->load->helper('form');
        header('Access-Control-Allow-Origin: *');
		header('Access-Control-Allow-Methods: GET, POST');
		header("Access-Control-Allow-Headers: X-Requested-With");
    }
	
	public function fetchAllMeetings(){
        
		$join = [
			['user_account_details', 'meetings.UA_ID = user_account_details.UA_ID', 'LEFT']
		];
		$meeting = $this->Meetings_model->list_all(null, null, null, null, $join, null);

		if($meeting){
			$response = array(
				'status' => 'SUCCESS',
				'message' => 'SUCCESS FETCHING USER DATA!',
				'payload' => $meeting
			);
		}else{
			$response = array(
				'status'=>'ERROR',
				'message'=>'ERROR FETCHING'
			);
		}
		echo json_encode($response);
	}
    public function createMeeting(){
		$payload = json_decode(file_get_contents('php://input'));
		if ($payload != null) {
			$data = array();
			$required_param = 4;

			if(isset($payload->M_NAME) && !empty($payload->M_NAME)){
				$data = array_merge($data, array('M_NAME' => $payload->M_NAME));
				$required_param--;
			}
			if(isset($payload->M_SCHEDULE_START) && !empty($payload->M_SCHEDULE_START)){
				$data = array_merge($data, array('M_SCHEDULE_START' => $payload->M_SCHEDULE_START));
				$required_param--;
			}
			if(isset($payload->M_SCHEDULE_END) && !empty($payload->M_SCHEDULE_END)){
				$data = array_merge($data, array('M_SCHEDULE_END' => $payload->M_SCHEDULE_END));
				$required_param--;
			}
			if(isset($payload->UA_ID) && !empty($payload->UA_ID)){
				$data = array_merge($data, array('UA_ID' => $payload->UA_ID));
				$required_param--;
			}
            $data = array_merge($data, array('M_CREATED_AT' => date('Y-m-d')));
            
			if($required_param == 0){
                $meeting = $this->Meetings_model->create($data);

                if($meeting){
                    $response = array(
                        'status' => 'SUCCESS',
                        'message' => 'SUCCESS INSERTING DATA!',
                        'payload' => $meeting
                    );
                }else{
                    $response = array(
                        'status' => 'ERROR',
                        'message' => 'ERROR ON INSERTING DATA!'
                    );
                }
			}else{
				$response = array(
					'status' => 'ERROR',
					'message' => 'ALL FIELDS ARE REQUIRED!'
				);
			}
        } else {
			$response = array(
				'status' => 'ERROR',
				'message' => 'PLEASE CHECK YOUR DATA!'
			);
		}
		echo json_encode($response);
    }
    public function joinMeeting(){
		$payload = json_decode(file_get_contents('php://input'));
		if ($payload != null) {
            
			$where = [
				'M_ID' => $payload->M_ID,
				'UA_ID' => $payload->UA_ID,
			];
			$checkIfExist = $this->Participants_model->get($where);
			if($checkIfExist){
				$response = array(
					'status' => 'ERROR',
					'message' => 'THIS PARTICIPANT ALREADY EXIST!'
				);
				echo json_encode($response);
				exit();
			}

            $data = array(
                'M_ID' => $payload->M_ID,
                'UA_ID' => $payload->UA_ID,
                'P_CREATED_AT' => date('Y-m-d')
            );

            $joinMeeting = $this->Participants_model->create($data);

            if($joinMeeting){
                $response = array(
                    'status' => 'SUCCESS',
                    'message' => 'SUCCESS INSERTING DATA!',
                    'payload' => $joinMeeting
                );
            }else{
                $response = array(
                    'status' => 'ERROR',
                    'message' => 'ERROR ON INSERTING DATA!'
                );
            }
        } else {
			$response = array(
				'status' => 'ERROR',
				'message' => 'PLEASE CHECK YOUR DATA!'
			);
		}
		echo json_encode($response);
    }
    public function insertTranscription(){
		$payload = json_decode(file_get_contents('php://input'));
		if ($payload != null) {
            $data = array(
                'M_ID' => $payload->M_ID,
                'UA_ID' => $payload->UA_ID,
                'S_TRANSCRIPTION' => $payload->S_TRANSCRIPTION,
                'M_CREATED_AT' => date('Y-m-d')
            );
            $insertStatement = $this->Statements_model->create($data);

            if($insertStatement){
                $response = array(
                    'status' => 'SUCCESS',
                    'message' => 'SUCCESS INSERTING DATA!',
                    'payload' => $insertStatement
                );
            }else{
                $response = array(
                    'status' => 'ERROR',
                    'message' => 'ERROR ON INSERTING DATA!'
                );
            }
        } else {
			$response = array(
				'status' => 'ERROR',
				'message' => 'PLEASE CHECK YOUR DATA!'
			);
		}
		echo json_encode($response);
    }
    public function listAllTranscription(){
		$payload = json_decode(file_get_contents('php://input'));
		if ($payload != null) {

			$join = [
				['user_account_details', 'statements.UA_ID = user_account_details.UA_ID', 'LEFT']
			];
			$where = [
				'statements.M_ID' => $payload->M_ID,
			];
            $listAllTranscription = $this->Statements_model->list_all($where, null, null, null, $join);

            if($listAllTranscription){
                    $response = array(
                    'status' => 'SUCCESS',
                    'message' => 'SUCCESS FETCHING DATA!',
                    'payload' => $listAllTranscription
                );
            }else{
                $response = array(
                    'status' => 'ERROR',
                    'message' => 'ERROR ON FETCHING DATA!'
                );
            }
        } else {
			$response = array(
				'status' => 'ERROR',
				'message' => 'PLEASE CHECK YOUR DATA!'
			);
		}
		echo json_encode($response);
    }
    public function listAllTranscriptionByUserID(){
		$payload = json_decode(file_get_contents('php://input'));
		if ($payload != null) {

			$join = [
				['user_account_details', 'statements.UA_ID = user_account_details.UA_ID', 'LEFT']
			];
			$where = [
				'statements.M_ID' => $payload->M_ID,
				'statements.UA_ID' => $payload->UA_ID,
			];
            $listAllTranscription = $this->Statements_model->list_all($where, null, null, null, $join);

            if($listAllTranscription){
                    $response = array(
                    'status' => 'SUCCESS',
                    'message' => 'SUCCESS FETCHING DATA!',
                    'payload' => $listAllTranscription
                );
            }else{
                $response = array(
                    'status' => 'ERROR',
                    'message' => 'ERROR ON FETCHING DATA!'
                );
            }
        } else {
			$response = array(
				'status' => 'ERROR',
				'message' => 'PLEASE CHECK YOUR DATA!'
			);
		}
		echo json_encode($response);
    }
    public function listAllParticipantsByM_ID(){
		$payload = json_decode(file_get_contents('php://input'));
		if ($payload != null) {
            $join = [
				['user_account_details', 'participants.UA_ID = user_account_details.UA_ID', 'LEFT']
			];
			$where = [
				'participants.M_ID' => $payload->M_ID,
			];
            $listAllParticipantsByM_ID = $this->Participants_model->list_all($where, null, null, null, $join);

            if($listAllParticipantsByM_ID){
                    $response = array(
                    'status' => 'SUCCESS',
                    'message' => 'SUCCESS FETCHING DATA!',
                    'payload' => $listAllParticipantsByM_ID
                );
            }else{
                $response = array(
                    'status' => 'ERROR',
                    'message' => 'ERROR ON FETCHING DATA!'
                );
            }
        } else {
			$response = array(
				'status' => 'ERROR',
				'message' => 'PLEASE CHECK YOUR DATA!'
			);
		}
		echo json_encode($response);
    }
    public function updateMeeting(){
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
                $response = array(
                    'status' => 'SUCCESS',
                    'message' => 'SUCCESS UPDATING DATA!',
                    // 'payload' => $updateMeeting
                );
            }else{
                $response = array(
                    'status' => 'ERROR',
                    'message' => 'ERROR ON UPDATING DATA!'
                );
            }
        } else {
			$response = array(
				'status' => 'ERROR',
				'message' => 'PLEASE CHECK YOUR DATA!'
			);
		}
		echo json_encode($response);
    }
}
