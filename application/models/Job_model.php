<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Job_model extends CI_Model {
	public function postAJobImmediateAndScheduled($payload){
		if($payload != null){
			$data = array();
			if(isset($payload->LOV_ID) && !empty($payload->LOV_ID)){
				$data = array_merge($data, array('LOV_ID' => $payload->LOV_ID));
			}
			if(isset($payload->JOB_DESC) && !empty($payload->JOB_DESC)){
				$data = array_merge($data, array('JOB_DESC' => $payload->JOB_DESC));
			}
			if(isset($payload->JOB_RATE) && !empty($payload->JOB_RATE)){
				$data = array_merge($data, array('JOB_RATE' => $payload->JOB_RATE));
			}
			if(isset($payload->LOCATION) && !empty($payload->LOCATION)){
				$data = array_merge($data, array('LOCATION' => $payload->LOCATION));
			}
			if(isset($payload->DATE_START) && !empty($payload->DATE_START)){
				$data = array_merge($data, array('DATE_START' => $payload->DATE_START));
				$data = array_merge($data, array('STATUS' => 2));
			}else{
				$data = array_merge($data, array('DATE_START' => date('Y-m-d H:i:s')));
			}
			if(isset($payload->DATE_END) && !empty($payload->DATE_END)){
				$data = array_merge($data, array('DATE_END' => $payload->DATE_END));
			}
			if(isset($payload->CREATED_BY) && !empty($payload->CREATED_BY)){
				$data = array_merge($data, array('CREATED_BY' => $payload->CREATED_BY));
				$data = array_merge($data, array('CREATED_DATE' => date('Y-m-d H:i:s')));
			}
			if(isset($payload->PAYMENT_TERMS) && !empty($payload->PAYMENT_TERMS)){
				$data = array_merge($data, array('PAYMENT_TERMS' => $payload->PAYMENT_TERMS));
			}
			if(isset($payload->JOB_DURATION) && !empty($payload->JOB_DURATION)){
				$data = array_merge($data, array('JOB_DURATION' => $payload->JOB_DURATION));
			}
			$insert = $this->db->insert('job', $data);
			if($insert){
				$response = array(
					'status' => 'SUCCESS',
					'message' => 'SUCCESSFULLY POSTED JOB'
				);
			}else{
				$response = array(
					'status' => 'ERROR',
					'message' => 'ERROR INSERTING JOB'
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
	public function changeJobToActive()
	{
		$this->db->select('JOB_ID');
		$this->db->like('DATE_START', date('Y-m-d H'));
		$this->db->where('DATE_START !=', null);
		$this->db->where('STATUS', 2);
		$this->db->limit(1);
		$get = $this->db->get('job');
		if($get->num_rows() > 0){
			$this->db->reconnect();
			$this->db->set('STATUS', 1);
			$this->db->where('JOB_ID', $get->row()->JOB_ID);
			$update = $this->db->update('job');
			if($this->db->affected_rows() > 0){
				$response = array(
					'status' => 'SUCCESS',
					'message' => 'SUCCESS UPDATING!'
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
				'message' => 'DATA NOT FOUND!'
			);
		}
		return json_encode($response);
	}
	public function changeJobToDeactive()
	{
		$this->db->select('JOB_ID');
		$this->db->like('DATE_END', date('Y-m-d H'));
		$this->db->where('DATE_START !=', null);
		$this->db->where('STATUS', 1);
		$this->db->limit(1);
		$get = $this->db->get('job');
		if($get->num_rows() > 0){
			$this->db->reconnect();
			$this->db->set('STATUS', 2);
			$this->db->where('JOB_ID', $get->row()->JOB_ID);
			$update = $this->db->update('job');
			if($this->db->affected_rows() > 0){
				$response = array(
					'status' => 'SUCCESS',
					'message' => 'SUCCESS UPDATING!'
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
				'message' => 'DATA NOT FOUND!'
			);
		}
		return json_encode($response);
	}
	public function fetchAvailableJobs(){
		$this->db->select('j.*, l.LOV_NAME');
		$this->db->from('job as j');
		$this->db->join('lov as l', 'j.LOV_ID = l.LOV_ID', 'left');
		$this->db->where('j.STATUS', 1);
		$get = $this->db->get('');
		if($get->num_rows() > 0){
			$response = array(
				'status' => 'SUCCESS',
				'message' => 'SUCCESS FETCHING JOBS!',
				'payload' => $get->result()
			);
		}else{
			$response = array(
				'status' => 'ERROR',
				'message' => 'DATA NOT FOUND!'
			);
		}
		return json_encode($response);
	}
	public function upsertLov($payload){
		if($payload != null){
			switch ($payload->METHOD){
				case 'insert':
					$data = array();
					$required_param = 3;
					if(isset($payload->LOV_NAME) && !empty($payload->LOV_NAME)){
						$data = array_merge($data, array('LOV_NAME' => $payload->LOV_NAME));
						$required_param--;
					}
					if(isset($payload->LOV_CATEGORY) && !empty($payload->LOV_CATEGORY)){
						$data = array_merge($data, array('LOV_CATEGORY' => $payload->LOV_CATEGORY));
						$required_param--;
					}
					if(isset($payload->CREATED_BY) && !empty($payload->CREATED_BY)){
						$data = array_merge($data, array('CREATED_BY' => $payload->CREATED_BY));
						$data = array_merge($data, array('CREATED_DATE' => date('Y-m-d H:i:s')));
						$required_param--;
					}
					if($required_param == 0){
						#check lov name if already existing
						$check = $this->db->get_where('lov', array('LOV_NAME' => $payload->LOV_NAME));
						if($check->num_rows() > 0 ){
							$response = array(
								'status' => 'ERROR',
								'message' => 'LOV NAME ALREADY EXISTING!'
							);
						}else{	
							$insert = $this->db->insert('lov', $data);
							if($insert){
								$response = array(
									'status' => 'SUCCESS',
									'message' => 'SUCCESSFULLY INSERTED NEW DATA!'
								);
							}else{
								$response = array(
									'status' => 'ERROR',
									'message' => 'ERROR INSERTING LOV '
								);
							}
						}
					}else{
						$response = array(
							'status' => 'ERROR',
							'message' => 'ALL PARAMETER IS REQUIRED!'
						);
					}
					break;
				case 'update':
					# code...
					$required_param = 3;
					$data = array();
					if(isset($payload->LOV_ID) && !empty($payload->LOV_ID)){
						
						$required_param--;
					}
					if(isset($payload->LOV_NAME) && !empty($payload->LOV_NAME)){
						$data = array_merge($data, array('LOV_NAME' => $payload->LOV_NAME));
						$required_param--;
					}
					if(isset($payload->LASTMODIFIED_BY) && !empty($payload->LASTMODIFIED_BY)){
						$data = array_merge($data, array('LASTMODIFIED_BY' => $payload->LASTMODIFIED_BY));
						$data = array_merge($data, array('LASTMODIFIED_DATE' => date('Y-m-d H:i:s')));
						$required_param--;
					}
					if(isset($payload->STATUS) && !empty($payload->STATUS)){
						$data = array_merge($data, array('STATUS' => $payload->STATUS));
					}
					if($required_param == 0){
						#check lov name if already existing
						$this->db->select("*");
						$this->db->where('LOV_NAME !=', $payload->LOV_NAME);
						$this->db->where('LOV_ID', $payload->LOV_ID);
						$check = $this->db->get('lov');
						if($check->num_rows() > 0 ){
							$this->db->where('LOV_ID', $payload->LOV_ID);
							$update = $this->db->update('lov', $data);
							if($update){
								$response = array(
									'status' => 'SUCCESS',
									'message' => 'SUCCESSFULLY UPDATED DATA!'
								);
							}else{
								$response = array(
									'status' => 'ERROR',
									'message' => 'ERROR UPDATING DATA'
								);
							}
						}else{	
							$response = array(
								'status' => 'ERROR',
								'message' => 'LOV NAME ALREADY EXISTING!'
							);
						}
					}else{
						$response = array(
							'status' => 'ERROR',
							'message' => 'ALL PARAMETER IS REQUIRED!'
						);
					}
					break;
				case 'fetchByID':
					if(isset($payload->LOV_ID) && !empty($payload->LOV_ID)){
						$get = $this->db->get_where('lov', array('LOV_ID' => $payload->LOV_ID));
						if($get->num_rows() > 0){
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
					}else{
						$response = array(
							'status' => 'ERROR',
							'message' => 'ALL FIELDS ARE REQUIRED!'
						);
					}
					break;
				case 'fetchByCategory':
					if(isset($payload->LOV_CATEGORY) && !empty($payload->LOV_CATEGORY)){
						$get = $this->db->get_where('lov', array('LOV_CATEGORY' => $payload->LOV_CATEGORY));
						if($get->num_rows() > 0){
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
	public function employerRatings($job_id){
		$sql = $this->db->query("SELECT AVG(RATINGS) AS EMPLOYER_RATINGS FROM employer_ratings WHERE JOB_ID = '".$job_id."'");
		if($sql->num_rows() > 0 ){
			$response = array(
				'status' => 'SUCCESS',
				'message' => 'SUCCESS FETCHING EMPLOYER RATINGS',
				'payload' => $sql->row()->EMPLOYER_RATINGS
			);
		}else{
			$response = array(
				'status' => 'ERROR',
				'message' => 'RATINGS NOT FOUND!'
			);
		}
		return json_encode($response);
	}
	public function countApplicantByJobID($job_id){
		$sql = $this->db->get_where('applicant', array('JOB_ID' => $job_id, 'STATUS' => 14));
		if($sql->num_rows() > 0){
			$response = array(
				'status' => 'SUCCESS',
				'message' => 'SUCCESSFULLY FETCHED APPLICANT BY JOB ID',
				'payload' => count($sql->result())
			);
		}else{
			$response = array(
				'status' => 'ERROR',
				'message' => 'NO APPLICANT APPLY TO THIS JOB!'
			);
		}
		return json_encode($response);
	}
	public function fetchJobByID($payload){
		if(isset($payload->JOB_ID) && !empty($payload->JOB_ID)){
			$this->db->select('j.*, j.CREATED_BY as EMPLOYER_ID, l.LOV_NAME, uad.UAD_FNAME, uad.UAD_LNAME, uad.UAD_MNAME');
			$this->db->from('job as j');
			$this->db->join('lov as l', 'j.LOV_ID = l.LOV_ID');
			$this->db->join('user_account_details uad', 'j.CREATED_BY = uad.UAM_ID');
			$this->db->where('j.JOB_ID', $payload->JOB_ID);
			$get = $this->db->get('');
			if($get->num_rows() > 0 ){
				$employer_ratings = json_decode($this->employerRatings($get->row()->JOB_ID));
				if($employer_ratings->status == 'SUCCESS'){
					$get->row()->EMPLOYER_RATINGS = $employer_ratings->payload;
				}else{
					$get->row()->EMPLOYER_RATINGS = null;
				}
				$count_applicant = json_decode($this->countApplicantByJobID($get->row()->JOB_ID));
				if($count_applicant->status == 'SUCCESS'){
					$get->row()->COUNT_APPLICANT = $count_applicant->payload;
				}else{
					$get->row()->COUNT_APPLICANT = null;
				}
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
		}else{
			$response = array(
				'status' => 'ERROR',
				'message' => 'PLEASE CHECK YOUR DATA!'
			);
		}
		return json_encode($response);
	}
	public function fetchEmployerTotalRatingsAndReviewer($payload){
		if($payload != null){
			$this->db->select('CONCAT(COALESCE(uad.UAD_FNAME, " "), " ",COALESCE(uad.UAD_MNAME," ")," ", COALESCE(uad.UAD_LNAME," ")) as EMPLOYER_NAME');
			$this->db->from('user_account_details as uad');
			$this->db->where('uad.UAM_ID', $payload->USER_ID);
			$employer_name = $this->db->get('');
			if($employer_name->num_rows() > 0){
				$employer_ratings = json_decode($this->employerRatings($payload->JOB_ID));
				$total_ratings = '';
				if($employer_ratings->status == 'SUCCESS'){
					$total_ratings = $employer_ratings->payload;
				}else{
					$total_ratings = null;
				}
				$this->db->reconnect();
				$this->db->select('CONCAT(COALESCE(uad.UAD_FNAME, " "), " ",COALESCE(uad.UAD_MNAME," ")," ", COALESCE(uad.UAD_LNAME," ")) as REVIEWER_NAME, er.CREATED_DATE, er.REVIEW, er.RATINGS');
				$this->db->from('employer_ratings as er');
				$this->db->join('user_account_details as uad', 'er.USER_ID = uad.UAM_ID');
				$this->db->where('er.JOB_ID', $payload->JOB_ID);
				$get = $this->db->get('');
				if($get->num_rows() > 0 ){
					$response = array(
						'status' => 'SUCCESS',
						'message' => 'SUCCESSFULLY FETCHED DATA!',
						'employer_name' => $employer_name->row()->EMPLOYER_NAME,
						'total_ratings' => $total_ratings,
						'payload' => $get->result()
					);
				}else{
					$response = array(
						'status' => 'SUCCESS',
						'message' => 'SUCCESSFULLY FETCHED DATA!',
						'employer_name' => $employer_name->row()->EMPLOYER_NAME,
						'total_ratings' => $total_ratings,
						'payload' => 'NO REVIWER FOUND!'
					);
				}
			}else{
				$response = array(
					'status' => 'ERROR',
					'message' => 'EMPLOYER DETAILS CANNOT FOUND!'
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
	public function fetchAllJobPostByUserID($payload){
		if($payload != null){
			$this->db->select('j.*, j.CREATED_BY as EMPLOYER_ID, l.LOV_NAME, uad.UAD_FNAME, uad.UAD_LNAME, uad.UAD_MNAME');
			$this->db->from('job as j');
			$this->db->join('lov as l', 'j.LOV_ID = l.LOV_ID');
			$this->db->join('user_account_details uad', 'j.CREATED_BY = uad.UAM_ID');
			$this->db->where('j.CREATED_BY', $payload->USER_ID);
			$this->db->where_not_in('j.STATUS', array(2,19,20));
			$post_list = $this->db->get('');
			if($post_list->num_rows() > 0){	
				$response = array(
					'status' => 'SUCCESS',
					'message' => 'SUCCESSFULLY FETCHED JOB POST',
					'payload' => $post_list->result()
				);
			}else{
				$response = array(
					'status' => 'ERROR',
					'message' => 'JOB POST NOT FOUND!'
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
	public function fetchAllApplicantByJobID($payload){
		if($payload != null){
			$this->db->select('app.APP_ID, uad.UAM_ID, CONCAT(COALESCE(uad.UAD_FNAME, " "), " ",COALESCE(uad.UAD_MNAME," ")," ", COALESCE(uad.UAD_LNAME," ")) as APPLICANT_NAME, uad.CURRENT_LOCATION, app.JOB_ID');
			$this->db->from('applicant as app');
			$this->db->join('user_account_details as uad', 'app.USER_ID = uad.UAM_ID', 'left');
			$this->db->where_not_in('app.STATUS', array(2,19,20,15,14));
			$this->db->where('app.JOB_ID', $payload->JOB_ID);
			$sql = $this->db->get('');
			if($sql->num_rows() > 0){
				
				foreach ($sql->result() as $key => $value) {
					$this->load->model('Applicant_model');
					$applicant_ratings = json_decode($this->Applicant_model->applicantRatings($value->UAM_ID));
					if($applicant_ratings->status == 'SUCCESS'){
						$sql->row($key)->APPLICANT_RATINGS = $applicant_ratings->payload;
					}else{
						$sql->row($key)->APPLICANT_RATINGS = null;
					}
				}
				$response = array(
					'status' => 'SUCCESS',
					'message' => 'SUCCESSFULLY FETCHED APPLICANT DETAILS',
					'payload' => $sql->result()
				);
			}else{
				$response = array(
					'status' => 'ERROR',
					'message' => 'APPLICANT NOT FOUND!'
				);
			}
		}else{
			$response = array(
				'status' => 'ERROR',
				'message' => 'NO APPLICANT APPLY TO THIS JOB!'
			);
		}
		return json_encode($response);
	}
	public function fetchAllApproveApplicant($payload){
		if($payload != null){
			$job_id = array();
			
			$this->db->select('l.LOV_NAME, app.APP_ID, j.JOB_ID, CONCAT(COALESCE(uad.UAD_FNAME, " "), " ",COALESCE(uad.UAD_MNAME," ")," ", COALESCE(uad.UAD_LNAME," ")) as APPLICANT_NAME');
			$this->db->from('job as j');
			$this->db->join('applicant as app', 'j.JOB_ID = app.JOB_ID', 'left');
			$this->db->join('lov as l', 'l.LOV_ID = j.LOV_ID');
			$this->db->join('user_account_details as uad', 'app.USER_ID = uad.UAM_ID');
			$this->db->where('j.CREATED_BY', $payload->USER_ID);
			$this->db->where('app.STATUS', 14);
			$get = $this->db->get('');
			if($get->num_rows() > 0){
				$response = array(
					'status' => 'SUCCESS',
					'message' => 'SUCCESSFULLY FETCHED APPROVE APPLICANT!',
					'payload' => $get->result()
				);
			}else{
				$response = array(
					'status' => 'ERROR',
					'message' => 'APPROVE APPLICANT NOT FOUND!'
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
	public function rateApplicant($payload){
		if($payload != null){
			$data = array();
			$required_param = 5;
			if(isset($payload->JOB_ID) && !empty($payload->JOB_ID)){
				$data = array_merge($data, array('JOB_ID' => $payload->JOB_ID));
				$required_param--;
			}
			if(isset($payload->APPLICANT_ID) && !empty($payload->APPLICANT_ID)){
				$data = array_merge($data, array('USER_ID' => $payload->APPLICANT_ID));
				$required_param--;
			}
			if(isset($payload->RATINGS) && !empty($payload->RATINGS)){
				$data = array_merge($data, array('RATINGS' => $payload->RATINGS));
				$required_param--;
			}
			if(isset($payload->REVIEW) && !empty($payload->REVIEW)){
				$data = array_merge($data, array('REVIEW' => $payload->REVIEW));
				$required_param--;
			}
			if(isset($payload->CREATED_BY) && !empty($payload->CREATED_BY)){
				$data = array_merge($data, array('CREATED_BY' => $payload->CREATED_BY));
				$data = array_merge($data, array('CREATED_DATE' => date('Y-m-d H:i:s')));
				$required_param--;
			}
			if($required_param == 0){
				$insert = $this->db->insert('applicant_ratings', $data);
				if($insert){
					$response = array(
						'status' => 'SUCCESS',
						'message' => 'SUCCESSFULLY INSERTED APPLICANT RATE AND REVIEW',
						'payload' => $this->db->insert_id()
					);
				}else{
					$response = array(
						'status' => 'ERROR',
						'message' => 'ERROR INSERTING APPLICANT RATE AND REVIEW!'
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