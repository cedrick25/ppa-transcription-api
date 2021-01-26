<?php
defined('BASEPATH') OR exit('No direct script access allowed');
header("Access-Control-Allow-Origin: *");
class User_accounts_model extends CI_Model {
	public function upsertUserAccount($payload){
		if($payload != null){
			switch ($payload->METHOD) {
				case 'insert':
					$data = array();
					$required_param = 3;
					$this->db->where('UAM_EMAIL', $payload->UAM_EMAIL);
					$checkEmailIfExisting = $this->db->get('user_account_main');
					if($checkEmailIfExisting->num_rows() > 0 ){
						$response = array(
							'status' => 'ERROR',
							'message' => 'EMAIL ALREADY EXISTING!'
						);
						return json_encode($response);
						exit();
					}
					if(isset($payload->UAM_EMAIL) && !empty($payload->UAM_EMAIL)){
						$data = array_merge($data, array('UAM_EMAIL' => $payload->UAM_EMAIL));
						$required_param--;
					}
					if(isset($payload->UAM_PASSWORD) && !empty($payload->UAM_PASSWORD)){
						$password = $payload->UAM_PASSWORD;
						$required_param--;
					}
					if(isset($payload->UAM_REPASSWORD) && !empty($payload->UAM_REPASSWORD)){
						$retype_password = $payload->UAM_REPASSWORD;
						$required_param--;
					}
					if($required_param == 0){
						if($password == $retype_password){
							$data = array_merge($data, array('UAM_PASSWORD' => $this->encryption->encrypt($payload->UAM_PASSWORD)));
							$insert = $this->db->insert('user_account_main', $data);
							if($insert){
								$payload->UAM_ID = $this->db->insert_id();
								$account_details = json_decode($this->upsertUserAccountDetails((object)$payload));
								if($account_details->status == 'SUCCESS'){
									$response = array(
										'status' => 'SUCCESS',
										'message' => 'SUCCESS INSERTING USER ACCOUNTS!',
										'payload' => $payload->UAM_ID
									);
								}else{
									$response = array(
										'status' => 'ERROR',
										'message' => 'ERROR ON INSERTING USER ACCOUNT DETAILS!'
									);
								}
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
				case 'updateAccountDetails':
					$required_param = 1;
					if(isset($payload->USER_TYPE_ID) && !empty($payload->USER_TYPE_ID)){
						$this->db->set('USER_TYPE_ID', $payload->USER_TYPE_ID);
					}
					if(isset($payload->STATUS) && !empty($payload->STATUS)){
						$this->db->set('STATUS', $payload->STATUS);
					}
					if(isset($payload->UAM_ID) && !empty($payload->UAM_ID)){
						$this->db->WHERE('UAM_ID', $payload->UAM_ID);
						$required_param--;
					}
					if($required_param == 0){
						
						$update = $this->db->update('user_account_main');
						if($this->db->affected_rows() > 0){
							$response = array(
								'status' => 'SUCCESS',
								'message' => 'SUCCESSFULLY UPDATED USER ACCOUNT!'
							);
						}else{
							$response = array(
								'status' => 'ERROR',
								'message' => 'NO DATA HAS BEEN UPDATED!'
							);
						}
						
					}else{
						$response = array(
							'status' => 'ERROR',
							'message' => 'ALL FIELDS ARE REQUIRED!'
						);
					}
					break;
				case 'changePassword':
					$required_param = 4;
					$old_password = '';
					$new_password = '';
					$retype_password = '';
					if(isset($payload->RETYPE_PASSWORD) && !empty($payload->RETYPE_PASSWORD)){
						$retype_password = $payload->RETYPE_PASSWORD;
						$required_param--;
					}
					if(isset($payload->NEW_PASSWORD) && !empty($payload->NEW_PASSWORD)){
						$new_password = $payload->NEW_PASSWORD;
						$required_param--;
					}
					if(isset($payload->OLD_PASSWORD) && !empty($payload->OLD_PASSWORD)){
						$old_password = $payload->OLD_PASSWORD;
						$required_param--;
					}
					if(isset($payload->UAM_ID) && !empty($payload->UAM_ID)){
						$required_param--;
					}
					if($required_param == 0){
						$get = $this->db->get_where('user_account_main', array('UAM_ID' => $payload->UAM_ID));
						if($get->num_rows() > 0){
							if($this->encryption->decrypt($get->row()->UAM_PASSWORD) == $old_password){
								if($new_password == $retype_password){
									$this->db->set('UAM_PASSWORD', $this->encryption->encrypt($new_password));
									$this->db->where('UAM_ID', $payload->UAM_ID);
									$update = $this->db->update('user_account_main');
									if($this->db->affected_rows() > 0 ){
										$response = array(
											'status' => 'SUCCESS',
											'message' => 'SUCCESSFULLY UPDATED PASSWORD!'
										);
									}else{
										$response = array(
											'status' => 'ERROR',
											'message' => 'NO DATA HAS BEEN UPDATED!'
										);
									}
								}else{
									$response = array(
										'status' => 'ERROR',
										'message' => 'NEW PASSWORD DID NOT MATCH!'
									);
								}
							}else{
								$response = array(
									'status' => 'ERROR',
									'message' => 'OLD PASSWORD DID NOT MATCH!'
								);
							}
						}else{
							$response = array(
								'status' => 'ERROR',
								'message' => 'DATA NOT FOUND!'
							);
						}
					}else{
						$response = array(
							'status' => 'ERROR',
							'message' => 'ALL FIELDS ARE REQUIRED!'
						);
					}
					break;
				case 'fetchByUserID':
					$required_param = 1;
					$this->db->select('uam.*, uad.*, ut.USER_TYPE_NAME, s.STATUS_NAME');
					$this->db->from('user_account_main as uam');
					$this->db->join('user_account_details as uad', 'uam.UAM_ID = uad.UAM_ID');
					$this->db->join('user_type as ut', 'uam.USER_TYPE_ID = ut.USER_TYPE_ID', 'left');
					$this->db->join('status as s', 'uam.STATUS = s.STATUS_ID');
					if(isset($payload->UAM_ID) && !empty($payload->UAM_ID)){
						$this->db->where('uam.UAM_ID', $payload->UAM_ID);
						$required_param--;
					}
					if($required_param == 0){
						$get = $this->db->get('');
						if($get->num_rows() > 0 ){
							$response = array(
								'status' => 'SUCCESS',
								'message' => 'SUCCESSFULLY FETCHED DATA!',
								'payload' => array('UAM_ID' =>$get->row()->UAM_ID,'UAM_EMAIL' =>$get->row()->UAM_EMAIL,'UAD_FNAME' =>$get->row()->UAD_FNAME,'UAD_MNAME' =>$get->row()->UAD_MNAME,'UAD_LNAME' =>$get->row()->UAD_LNAME,'UAD_COUNTRY' =>$get->row()->UAD_COUNTRY,'UAD_COUNTRY_CODE' =>$get->row()->UAD_COUNTRY_CODE,'UAD_CONTACT_NUM' =>$get->row()->UAD_CONTACT_NUM,'UAD_AVATAR' =>$get->row()->UAD_AVATAR,'USER_TYPE_NAME' =>$get->row()->USER_TYPE_NAME,'UAM_PASSWORD' =>$this->encryption->decrypt($get->row()->UAM_PASSWORD), 'STATUS_NAME' => $get->row()->STATUS_NAME, 'STATUS_ID' => $get->row()->STATUS)
							);
						}else{
							$response = array(
								'status' => 'ERROR',
								'message' => 'DATA NOT FOUND!'
							);
						}
					}else{
						$response = array(
							'status' => 'ERROR',
							'message' => 'ALL FIELDS ARE REQUIRED!'
						);
					}
					break;
				case 'fetchAll':
					$required_param = 1;
					$this->db->select('uam.*, uad.*, ut.USER_TYPE_NAME, s.STATUS_NAME');
					$this->db->from('user_account_main as uam');
					$this->db->join('user_account_details as uad', 'uam.UAM_ID = uad.UAM_ID');
					$this->db->join('user_type as ut', 'uam.USER_TYPE_ID = ut.USER_TYPE_ID', 'left');
					$this->db->join('status as s', 'uam.STATUS = s.STATUS_ID');
					$get = $this->db->get('');
					$data = array();
					if($get->num_rows() > 0 ){
						foreach ($get->result() as $key => $value) {
							array_push($data, array('UAM_ID' =>$value->UAM_ID,'UAM_EMAIL' =>$value->UAM_EMAIL,'UAD_FNAME' =>$value->UAD_FNAME,'UAD_MNAME' =>$value->UAD_MNAME,'UAD_LNAME' =>$value->UAD_LNAME,'UAD_COUNTRY' =>$value->UAD_COUNTRY,'UAD_COUNTRY_CODE' =>$value->UAD_COUNTRY_CODE,'UAD_CONTACT_NUM' =>$value->UAD_CONTACT_NUM,'UAD_AVATAR' =>$value->UAD_AVATAR,'USER_TYPE_NAME' =>$value->USER_TYPE_NAME,'UAM_PASSWORD' =>$this->encryption->decrypt($value->UAM_PASSWORD), 'STATUS_NAME' => $value->STATUS_NAME, 'STATUS_ID' => $value->STATUS));
						}
						$response = array(
							'status' => 'SUCCESS',
							'message' => 'SUCCESSFULLY FETCHED DATA!',
							'payload' => $data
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
	public function upsertUserAccountDetails($payload){
		if($payload != null){
			switch ($payload->METHOD) {
				case 'insert':
					$data = array();
					$required_param = 5;
					if(isset($payload->UAD_FNAME) && !empty($payload->UAD_FNAME)){
						$data = array_merge($data, array('UAD_FNAME' => $payload->UAD_FNAME));
						$required_param--;
					}
					if(isset($payload->UAD_LNAME) && !empty($payload->UAD_LNAME)){
						$data = array_merge($data, array('UAD_LNAME' => $payload->UAD_LNAME));
						$required_param--;
					}
					if(isset($payload->UAD_COUNTRY) && !empty($payload->UAD_COUNTRY)){
						$data = array_merge($data, array('UAD_COUNTRY' => $payload->UAD_COUNTRY));
						$required_param--;
					}
					if(isset($payload->UAD_COUNTRY_CODE) && !empty($payload->UAD_COUNTRY_CODE)){
						$data = array_merge($data, array('UAD_COUNTRY_CODE' => $payload->UAD_COUNTRY_CODE));
						$required_param--;
					}
					if(isset($payload->UAD_CONTACT_NUM) && !empty($payload->UAD_CONTACT_NUM)){
						$data = array_merge($data, array('UAD_CONTACT_NUM' => $payload->UAD_CONTACT_NUM));
						$required_param--;
					}
					if($required_param == 0){
						$data = array_merge($data, array('UAM_ID' => $payload->UAM_ID, 'CREATED_DATE' => date('Y-m-d H:i:s')));
						$insert = $this->db->insert('user_account_details', $data);
						if($insert){
							$response = array(
								'status' => 'SUCCESS',
								'message' => 'SUCCESS INSERTING USER ACCOUNTS!',
								'payload' => $payload->UAM_ID
							);
						}else{
							$response = array(
								'status' => 'ERROR',
								'message' => 'ERROR ON INSERTING USER ACCOUNT DETAILS!'
							);
						}
					}else{
						$response = array(
							'status' => 'ERROR',
							'message' => 'ALL FIELDS ARE REQUIRED!'
						);
					}
					break;
				case 'update':
					$required_param = 1;
					$fields = ['UAD_FNAME', 'UAD_LNAME', 'UAD_COUNTRY', 'UAD_COUNTRY_CODE', 'UAD_CONTACT_NUM', 'UAD_MNAME'];
					if(isset($payload->UAM_ID) && !empty($payload->UAM_ID)){
						$required_param--;
					}
					$data = array();
					if($required_param == 0){
						foreach ($payload as $key => $value) {
							if(in_array($key, $fields) && $value != null){
								$data = array_merge($data, array($key => $value));
							}
						}
						$data = array_merge($data, array('LASTMODIFIED_BY' => $payload->LASTMODIFIED_BY, 'LASTMODIFIED_DATE' => date('Y-m-d H:i:s')));
						$this->db->where('UAM_ID', $payload->UAM_ID);
						$update = $this->db->update('user_account_details', $data);
						if($this->db->affected_rows() > 0){
							$response = array(
								'status' => 'SUCCESS',
								'message' => 'SUCCESSFULLY UPDATED USER ACCOUNT DETAILS!'
							);
						}else{
							$response = array(
								'status' => 'ERROR',
								'message' => 'NO DATA HAS BEEN UPDATED!'
							);
						}
					}else{
						$response = array(
							'status' => 'ERROR',
							'message' => 'ALL FIELDS ARE REQUIRED!'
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
	public function loginThruCredentials($payload){
		if($payload != null){
			$this->db->select('ut.USER_TYPE_NAME, uam.UAM_ID, uad.UAD_FNAME, uad.UAD_MNAME, uad.UAD_LNAME, uam.UAM_PASSWORD');
			$this->db->from('user_account_main as uam');
			$this->db->join('user_account_details as uad', 'uam.UAM_ID = uad.UAM_ID');
			$this->db->join('user_type as ut', 'uam.USER_TYPE_ID = ut.USER_TYPE_ID', 'left');
			$this->db->where('uam.UAM_EMAIL', $payload->UAM_EMAIL);
			#$this->db->where('uam.UAM_PASSWORD', $this->encryption->encrypt($payload->UAM_PASSWORD));
			$this->db->where_not_in('uam.STATUS', array(2,19,20));
			$get = $this->db->get('');
			if($get->num_rows() > 0){
				if($this->encryption->decrypt($get->row()->UAM_PASSWORD) == $payload->UAM_PASSWORD){
					$response = array(
						'status' => 'SUCCESS',
						'message' => 'SUCCESSFULLY LOGGED IN!',
						'payload' => array('UAM_ID' =>$get->row()->UAM_ID, 'UAD_FNAME' =>$get->row()->UAD_FNAME, 'UAD_MNAME' =>$get->row()->UAD_MNAME, 'UAD_LNAME' => $get->row()->UAD_LNAME, 'USER_TYPE_NAME' => $get->row()->USER_TYPE_NAME)
					);
				}else{
					$response = array(
						'status' => 'ERROR',
						'message' => 'PASSWORD DID NOT MATCH!'
					);
				}	
			}else{
				$response = array(
					'status' => 'ERROR',
					'message' => 'ACCOUNT NOT FOUND/INACTIVE/DELETED!'
				);
			}
		}else{
			$response = array(
				'status' => 'ERROR',
				'message' => 'PLEASE CHECK YOUR DATA!'
			);
		}
		return json_encode($response);
	}
	public function forgotPassword($payload){
		if($payload != null){
			$required_param = 3;
			if(isset($payload->EMAIL) && !empty($payload->EMAIL)){
				$required_param--;
			}
			if(isset($payload->NEW_PASSWORD) && !empty($payload->NEW_PASSWORD)){
				$required_param--;
			}
			if(isset($payload->RETYPE_PASSWORD) && !empty($payload->RETYPE_PASSWORD)){
				$required_param--;
			}
			if($required_param == 0){
				if($payload->NEW_PASSWORD == $payload->RETYPE_PASSWORD){
					$this->db->set('UAM_PASSWORD', $this->encryption->encrypt($payload->NEW_PASSWORD));
					$this->db->where('UAM_EMAIL', $payload->EMAIL);
					$update = $this->db->update('user_account_main');
					if($this->db->affected_rows() > 0){
						$response = array(
							'status' => 'SUCCESS',
							'message' => 'SUCCESSFULLY CHANGED PASSWORD!'
						);
					}else{
						$response = array(
							'status' => 'ERROR',
							'message' => 'ERROR UPDATING NEW PASSWORD!'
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
		}else{
			$response = array(
				'status' => 'ERROR',
				'message' => 'PLEASE CHECK YOUR DATA!'
			);
		}
		return json_encode($response);
	}

}
