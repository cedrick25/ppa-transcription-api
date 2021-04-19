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
		$useraccount = $this->Meetings_model->list_all(null, null, null, null, $join, null);

		if($useraccount){
			$response = array(
				'status' => 'SUCCESS',
				'message' => 'SUCCESS FETCHING USER DATA!',
				'payload' => $useraccount
			);
		}else{
			$response = array(
				'status'=>'ERROR',
				'message'=>'ERROR FETCHING'
			);
		}
		echo json_encode($response);
	}
}
