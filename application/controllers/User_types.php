<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use chriskacerguis\RestServer\RestController;

class User_types extends RestController {
    
	public function insertUsertTypes_post(){
		$payload = json_decode(file_get_contents('php://input'));
		if ($payload != null) {
			$data = array(
				'USER_TYPE_DESCRIPTION' => $payload->USER_TYPE_DESCRIPTION
			);
			$user= $this->User_types_model->create($data);

			if($user){

				$data = array(
					'UL_UA_ID' => "",
					'UL_DESCRIPTION' => "USERTYPES CREATED ( $payload->USER_TYPE_DESCRIPTION )",
					'UL_CREATED_AT' => date('Y-m-d h:i:sa'),
				);
				$userLogs= $this->User_logs_model->create($data);

				$this->response( [
					'status' => 'SUCCESS',
					'message' => 'SUCCESS INSERTING USER TYPES!',
					'payload' => $user
				], 200 );
			}else{
				$this->response( [
					'status'=>'ERROR',
					'message'=>'ERROR FETCHING',
				], 404 );
			}
		} else {
			$this->response( [
				'status'=>'ERROR',
				'message'=>'ERROR PLEASE CHECK YOUR DATA',
			], 404 );
		}
	}
	public function fetchUsertypesByID_get(){

		$user= $this->User_types_model->get($this->get( 'UT_ID' ));

		if($user){
			$this->response( [
				'status' => 'SUCCESS',
				'message' => 'SUCCESS FETCHING USER TYPES!',
				'payload' => $user
			], 200 );
		}else{
			$this->response( [
				'status'=>'ERROR',
				'message'=>'ERROR FETCHING',
			], 404 );
		}
		
	}
	public function fetchAllUsertypes_get(){
		
		$user= $this->User_types_model->list_all();

		if($user){
			
			$this->response( [
				'status' => 'SUCCESS',
				'message' => 'SUCCESS FETCHING USER TYPES!',
				'payload' => $user
			], 200 );
		}else{
			
			$this->response( [
				'status'=>'ERROR',
				'message'=>'ERROR FETCHING',
			], 404 );
		}
	}

}
