<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_types extends MY_Controller {
	function __construct() {
        parent::__construct();
       	$this->load->helper('form');
        header('Access-Control-Allow-Origin: *');
		header('Access-Control-Allow-Methods: GET, POST');
		header("Access-Control-Allow-Headers: X-Requested-With");
    }
	public function insertUsertTypes(){
		$payload = json_decode(file_get_contents('php://input'));
		if ($payload != null) {
			$data = array(
				'USER_TYPE_DESCRIPTION' => $payload->USER_TYPE_DESCRIPTION
			);
			$user= $this->User_types_model->create($data);

			if($user){
				$response = array(
					'status' => 'SUCCESS',
					'message' => 'SUCCESS INSERTING USER TYPES!',
					'payload' => $user
				);
			}else{
				$response = array(
					'status'=>'ERROR',
					'message'=>'ERROR FETCHING'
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
	public function fetchUsertypesByID(){
		$payload = json_decode(file_get_contents('php://input'));

		if ($payload != null) {
			$user= $this->User_types_model->get($payload->USER_TYPE_ID);

			if($user){
				$response = array(
					'status' => 'SUCCESS',
					'message' => 'SUCCESS FETCHING USER TYPES!',
					'payload' => $user
				);
			}else{
				$response = array(
					'status'=>'ERROR',
					'message'=>'ERROR FETCHING'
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
	public function fetchAllUsertypes(){
		
		$user= $this->User_types_model->list_all();

		if($user){
			$response = array(
				'status' => 'SUCCESS',
				'message' => 'SUCCESS FETCHING USER TYPES!',
				'payload' => $user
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
