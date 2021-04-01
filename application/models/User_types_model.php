<?php
defined('BASEPATH') OR exit('No direct script access allowed');
header("Access-Control-Allow-Origin: *");
class User_types_model extends CI_Model {
	public function upsertUserTypes($payload){
		if($payload != null){
			switch ($payload->METHOD) {
				case 'insert':
                    $data = array();
                    if(isset($payload->USER_TYPE_DESCRIPTION) && !empty($payload->USER_TYPE_DESCRIPTION)){
                        $data = array_merge($data, array('USER_TYPE_DESCRIPTION' => $payload->USER_TYPE_DESCRIPTION));
                    }
                    $insert = $this->db->insert('user_types', $data);
                    $response = array(
                        'status' => 'SUCCESS',
                        'message' => 'SUCCESS INSERTING USER TYPES!',
                        'payload' => $this->db->insert_id()
                    );
                break;
				case 'fetchById':
                    $this->db->select('*');
                    $this->db->from('user_types');
                    $this->db->where('USER_TYPE_ID', $payload->USER_TYPE_ID);
                    $query = $this->db->get();
					if($query){
						$data = $query->row();
                        $response = array(
                            'status' => 'SUCCESS',
                            'message' => 'SUCCESS INSERTING USER TYPES!',
                            'payload' => $data
                        );
					}else{
						$response = array(
							'status'=>'ERROR',
							'message'=>'ERROR FETCHING'
						);
					}
                break;
				case 'fetchAll':
                    $this->db->select('*');
                    $this->db->from('user_types');
                    $query = $this->db->get();
					if($query){
						$data = $query->row();
                        $response = array(
                            'status' => 'SUCCESS',
                            'message' => 'SUCCESS INSERTING USER TYPES!',
                            'payload' => $data
                        );
					}else{
						$response = array(
							'status'=>'ERROR',
							'message'=>'ERROR FETCHING'
						);
					}
                break;
				default:
					$response = array(
						'status' => 'ERROR',
						'message' => 'METHOD CANNOT BE EMPTY!'
					);
				break;
            }
		}else{
			$response = array(
				'status' => 'ERROR',
				'message' => 'PLEASE CHECK YOUR DATA!'
			);
		}
		return json_encode($response);
	}

}
