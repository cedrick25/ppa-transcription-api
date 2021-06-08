<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use chriskacerguis\RestServer\RestController;

class User_types extends RestController {
    
	public function insertUsertTypes_post(){
		$payload = json_decode(file_get_contents('php://input'));
		if ($payload != null) {
			$data = array(
				'user_type_description' => $payload->user_type_description
			);
			$user= $this->User_types_model->create($data);

			if($user){

				$data = array(
					'user_account_id' => "",
					'user_log_description' => "Usertypes Created ( $payload->user_type_description )",
					'created_at' => date('Y-m-d H:i:sa'),
				);
				$userLogs= $this->User_logs_model->create($data);

				$this->response( [
					'status' => 'Success',
					'message' => 'Success inserting user types!',
					'payload' => $user
				], 200 );
			}else{
				$this->response( [
					'status'=>'Error',
					'message'=>'Error fetching',
				], 404 );
			}
		} else {
			$this->response( [
				'status'=>'Error',
				'message'=>'Error please check your data!',
			], 404 );
		}
	}
	public function fetchUsertypesByID_get(){

		$user= $this->User_types_model->get($this->get( 'user_type_id' ));

		if($user){
			$this->response( [
				'status' => 'Success',
				'message' => 'Success fetching user types!',
				'payload' => $user
			], 200 );
		}else{
			$this->response( [
				'status'=>'Error',
				'message'=>'Error fetching',
			], 404 );
		}
		
	}
	public function fetchAllUsertypes_get(){
		
		$user= $this->User_types_model->list_all();

		if($user){
			$this->response( [
				'status' => 'Success',
				'message' => 'Success fetching user types!',
				'payload' => $user
			], 200 );
		}else{
			$this->response( [
				'status'=>'Error',
				'message'=>'Error fetching',
			], 404 );
		}
	}

}
