<?php
defined('BASEPATH') OR exit('No direct script access allowed');
header("Access-Control-Allow-Origin: *");
class User_accounts_model extends CI_Model {
	public function upsertUserAccounts($payload){
		if($payload != null){
			switch ($payload->METHOD) {
				case 'insert':
					$data = array();
					$required_param = 5;
					$this->db->where('UA_USREMAILADDRESS', $payload->UA_USREMAILADDRESS);
					$checkEmailIfExisting = $this->db->get('user_acounts');
					if($checkEmailIfExisting->num_rows() > 0 ){
						$response = array(
							'status' => 'ERROR',
							'message' => 'EMAIL ALREADY EXISTING!'
						);
						return json_encode($response);
						exit();
					}
					if(isset($payload->UA_USREMAILADDRESS) && !empty($payload->UA_USREMAILADDRESS)){
						$data = array_merge($data, array('UA_USREMAILADDRESS' => $payload->UA_USREMAILADDRESS));
						$required_param--;
					}
					if(isset($payload->UA_USRNAME) && !empty($payload->UA_USRNAME)){
						$data = array_merge($data, array('UA_USRNAME' => $payload->UA_USRNAME));
						$required_param--;
					}
					if(isset($payload->UA_USER_TYPE_ID) && !empty($payload->UA_USER_TYPE_ID)){
						$data = array_merge($data, array('UA_USER_TYPE_ID' => $payload->UA_USER_TYPE_ID));
						$required_param--;
					}
					if(isset($payload->UA_USRPASSWORD) && !empty($payload->UA_USRPASSWORD)){
						$password = $payload->UA_USRPASSWORD;
						$required_param--;
					}
					if(isset($payload->UA_REPASSWORD) && !empty($payload->UA_REPASSWORD)){
						$retype_password = $payload->UA_REPASSWORD;
						$required_param--;
					}
					if($required_param == 0){
						if($password == $retype_password){
							$data = array_merge($data, array('UA_USRPASSWORD' => $this->encryption->encrypt($payload->UA_USRPASSWORD)));
							$insert = $this->db->insert('user_acounts', $data);
							if($insert){
								$response = array(
									'status' => 'SUCCESS',
									'message' => 'SUCCESS INSERTING USER ACCOUNTS!',
									'payload' => $this->db->insert_id()
								);
							}else{
								$response = array(
									'status' => 'ERROR',
									'message' => 'ERROR ON INSERTING USER ACCOUNT!'
								);
							}
						}else{
							$response = array(
								'status' => 'ERROR',
								'message' => 'PASSWORD DID NOT MATCH!'
							);
						}
					}else{
						$response = array(
							'status' => 'ERROR',
							'message' => 'ALL FIELDS ARE REQUIRED!'
						);
					}
					break;
				case 'fetchById':
					$this->db->select('*');
					$this->db->from('user_acounts as ua');
					$this->db->join('user_types as ut', 'ut.USER_TYPE_ID = ua.UA_USER_TYPE_ID', 'left');
					$this->db->join('user_account_details as uad', 'ua.UA_ID = uad.UA_ID', 'left');
					$this->db->where('ua.UA_ID', $payload->UA_ID);
					$get = $this->db->get('');
					if($get->num_rows() > 0 ){
						$response = array(
							'status' => 'SUCCESS',
							'message' => 'SUCCESSFULLY FETCHED DATA!',
							'payload' => $get->row()
						);
					}else{
						$response = array(
							'status' => 'ERROR',
							'message' => 'DATA NOT FOUND!'
						);
					}
					break;
				case 'fetchAll':
					$this->db->select('*');
					$this->db->from('user_acounts as ua');
					$this->db->join('user_types as ut', 'ut.USER_TYPE_ID = ua.UA_USER_TYPE_ID', 'left');
					$this->db->join('user_account_details as uad', 'ua.UA_ID = uad.UA_ID', 'left');

					$get = $this->db->get('');
					if($get->num_rows() > 0 ){
						$response = array(
							'status' => 'SUCCESS',
							'message' => 'SUCCESSFULLY FETCHED DATA!',
							'payload' => $get->result()
						);
					}else{
						$response = array(
							'status' => 'ERROR',
							'message' => 'DATA NOT FOUND!'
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
	public function upsertUserAccountsDetails($payload){
		if($payload != null){
			switch ($payload->METHOD) {
				case 'insert':
					$data = array();
					$required_param = 4;
					if(isset($payload->UA_ID) && !empty($payload->UA_ID)){
						$data = array_merge($data, array('UA_ID' => $payload->UA_ID));
						$required_param--;
					}
					if(isset($payload->UAD_FNAME) && !empty($payload->UAD_FNAME)){
						$data = array_merge($data, array('UAD_FNAME' => $payload->UAD_FNAME));
						$required_param--;
					}
					if(isset($payload->UAD_MNAME) && !empty($payload->UAD_MNAME)){
						$data = array_merge($data, array('UAD_MNAME' => $payload->UAD_MNAME));
						$required_param--;
					}
					if(isset($payload->UAD_LNAME) && !empty($payload->UAD_LNAME)){
						$data = array_merge($data, array('UAD_LNAME' => $payload->UAD_LNAME));
						$required_param--;
					}
					if(isset($payload->UAD_SNAME) && !empty($payload->UAD_SNAME)){
						$data = array_merge($data, array('UAD_SNAME' => $payload->UAD_SNAME));
						// $required_param--;
					}
					if($required_param == 0){
						$insert = $this->db->insert('user_account_details', $data);
						if($insert){
							$response = array(
								'status' => 'SUCCESS',
								'message' => 'SUCCESS INSERTING USER ACCOUNTS!',
								'payload' => $this->db->insert_id()
							);
						}else{
							$response = array(
								'status' => 'ERROR',
								'message' => 'ERROR ON INSERTING USER ACCOUNT!'
							);
						}
					}else{
						$response = array(
							'status' => 'ERROR',
							'message' => 'ALL FIELDS ARE REQUIRED!'
						);
					}
					break;
				case 'fetchById':
					$this->db->select('*');
					$this->db->from('user_account_details');
					$this->db->where('UAD_ID', $payload->UAD_ID);
					$get = $this->db->get('');
					if($get->num_rows() > 0 ){
						$response = array(
							'status' => 'SUCCESS',
							'message' => 'SUCCESSFULLY FETCHED DATA!',
							'payload' => $get->row()
						);
					}else{
						$response = array(
							'status' => 'ERROR',
							'message' => 'DATA NOT FOUND!'
						);
					}
					break;
				case 'fetchAll':
					$this->db->select('*');
					$this->db->from('user_account_details');

					$get = $this->db->get('');
					if($get->num_rows() > 0 ){
						$response = array(
							'status' => 'SUCCESS',
							'message' => 'SUCCESSFULLY FETCHED DATA!',
							'payload' => $get->result()
						);
					}else{
						$response = array(
							'status' => 'ERROR',
							'message' => 'DATA NOT FOUND!'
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
	// public function forgotPassword($payload){
	// 	if($payload != null){
	// 		$required_param = 3;
	// 		if(isset($payload->EMAIL) && !empty($payload->EMAIL)){
	// 			$required_param--;
	// 		}
	// 		if(isset($payload->NEW_PASSWORD) && !empty($payload->NEW_PASSWORD)){
	// 			$required_param--;
	// 		}
	// 		if(isset($payload->RETYPE_PASSWORD) && !empty($payload->RETYPE_PASSWORD)){
	// 			$required_param--;
	// 		}
	// 		if($required_param == 0){
	// 			if($payload->NEW_PASSWORD == $payload->RETYPE_PASSWORD){
	// 				$this->db->set('UAM_PASSWORD', $this->encryption->encrypt($payload->NEW_PASSWORD));
	// 				$this->db->where('UAM_EMAIL', $payload->EMAIL);
	// 				$update = $this->db->update('user_account_main');
	// 				if($this->db->affected_rows() > 0){
	// 					$response = array(
	// 						'status' => 'SUCCESS',
	// 						'message' => 'SUCCESSFULLY CHANGED PASSWORD!'
	// 					);
	// 				}else{
	// 					$response = array(
	// 						'status' => 'ERROR',
	// 						'message' => 'ERROR UPDATING NEW PASSWORD!'
	// 					);
	// 				}
	// 			}else{
	// 				$response = array(
	// 					'status' => 'ERROR',
	// 					'message' => 'PASSWORD DID NOT MATCH!'
	// 				);
	// 			}
	// 		}else{
	// 			$response = array(
	// 				'status' => 'ERROR',
	// 				'message' => 'ALL FIELDS ARE REQUIRED!'
	// 			);
	// 		}
	// 	}else{
	// 		$response = array(
	// 			'status' => 'ERROR',
	// 			'message' => 'PLEASE CHECK YOUR DATA!'
	// 		);
	// 	}
	// 	return json_encode($response);
	// }

}
