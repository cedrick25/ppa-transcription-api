<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Applicant_model extends CI_Model {
	public function upsertJobPreference($payload){
		if($payload != null){
			$data = array();
			$method = $this->db->get_where('applicant_job_preference', array('USER_ID' => $payload->USER_ID));
			if($method->num_rows() > 0){
				foreach($payload->JOB_PREFERENCE as $key => $value){
					
					$this->db->set('STATUS' , $value->STATUS);
					$this->db->set('LASTMODIFIED_DATE' , date('Y-m-d H:i:s'));
					$this->db->where('LOV_ID', $value->LOV_ID);
					$this->db->where('USER_ID' , $payload->USER_ID);
					$update = $this->db->update('applicant_job_preference');
					if(!$update){
						$response = array(
							'status' => 'ERROR',
							'message' => 'ERROR UPDATING JOB PREFERENCE'
						);
						return json_encode($response);
						exit();
					}
				}
				$response = array(
					'status' => 'SUCCESS',
					'message' => 'SUCCESSFULLY UPDATED JOB PREFERENCE'
				);
			}else{
				foreach($payload->JOB_PREFERENCE as $key => $value){
					array_push($data, array('USER_ID' => $payload->USER_ID, 'LOV_ID' => $value->LOV_ID, 'CREATED_DATE' => date('Y-m-d H:i:s'), 'STATUS' => $value->STATUS));
				}
				$insert_batch = $this->db->insert_batch('applicant_job_preference', $data);
				if($insert_batch){
					$response = array(
						'status' => 'SUCCESS',
						'message' => 'SUCCESSFULLY INSERTED JOB PREFERENCE'
					);
				}else{
					$response = array(
						'status' => 'ERROR',
						'message' => 'ERROR INSERTING JOB PREFERENCE'
					);
				}
			}
			
		}else{
			$response = array(
				'status' => 'ERROR',
				'message' => 'PLEASE CHECK YOUR DATA!'
			);
		}
		return json_encode($response);
	}
	public function fetchJobPreferenceByUserID($payload){
		if($payload != null){
			$this->db->select('*');
			$this->db->where('USER_ID', $payload->USER_ID);
			if(isset($payload->STATUS) && !empty($payload->STATUS)){
				$this->db->where('STATUS', $payload->STATUS);
			}
			$get = $this->db->get('applicant_job_preference');
			if($get->num_rows() > 0 ){
				$response = array(
					'status' => 'SUCCESS',
					'message' => 'SUCCESSFULLY FETCHED JOB PREFERENCE',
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
				'message' => 'PLEASE CHECK YOUR DATA!'
			);
		}
		return json_encode($response);
	}
	public function lookForAJob($payload){
		#TODO
		if($payload != null){
			$data = array('STATUS' => 1, 'USER_ID' => $payload->USER_ID);
			$jp = json_decode($this->fetchJobPreferenceByUserID((object)$data));
			if($jp->status == 'SUCCESS'){
				$where_in = array();
				foreach ($jp->payload as $key => $value) {
					array_push($where_in, $value->LOV_ID);
				}
				$this->db->select('j.JOB_ID, l.LOV_NAME, j.CREATED_DATE, j.LOCATION, j.CREATED_BY');
				$this->db->from('job as j');
				$this->db->join('lov as l', 'j.LOV_ID = l.LOV_ID');
				$this->db->where('j.STATUS', 1);
				$this->db->where_in('j.LOV_ID', $where_in);
				$job_list = $this->db->get('');
				if($job_list->num_rows() > 0 ){
					foreach ($job_list->result() as $key => $value) {
						$job_list->row($key)->USER_CURRENT_LOCATION = $payload->LOCATION;
					}
					$this->db->set('CURRENT_LOCATION', $payload->LOCATION);
					$this->db->where('UAM_ID', $payload->USER_ID);
					$update = $this->db->update('user_account_details');
					if($update){
						$response = array(
							'status' => 'SUCCESS',
							'message' => 'SUCCESSFULLY FETCHED JOB AVAILABLE',
							'payload' => $job_list->result()
						);
					}else{
						$response = array(
							'status' => 'ERROR',
							'message' => 'ERROR ON UPDATING USER CURRENT LOCATION!'
						);
					}
				}else{
					$response = array(
						'status' => 'ERROR',
						'message' => 'NO JOB IS AVAILABLE RIGHT NOW. BASE ON YOUR PREFERENCE!'
					);
				}
			}else{
				$response = array(
					'status' => 'ERROR',
					'message' => 'COUDNT LOOK FOR A JOB. JOB PREFERENCE IS EMPTY!'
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
	public function submitApplication($payload){
		if($payload != null){
			#12 = pending
			$data = array('JOB_ID' => $payload->JOB_ID, 'USER_ID' =>$payload->USER_ID , 'CREATED_DATE' => date('Y-m-d H:i:s'), 'STATUS' => 12);
			$insert = $this->db->insert('applicant', $data);
			if($insert){
				$response = array(
					'status' => 'SUCCESS',
					'message' => 'SUCCESSFULLY SUBMITTED APPLICATION'
				);
			}else{
				$response = array(
					'status' => 'ERROR',
					'message' => 'ERROR INSERTING APPLICATION'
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
	public function fetchApplicationByStatus($payload){
		if($payload != null){
			$this->db->select('j.JOB_RATE, j.CREATED_DATE, j.JOB_DESC, l.LOV_NAME, j.JOB_ID, uad.UAD_FNAME, uad.UAD_LNAME, uad.UAD_MNAME');
			$this->db->from('applicant as app');
			$this->db->join('job as j', 'app.JOB_ID = j.JOB_ID');
			$this->db->join('lov as l', 'j.LOV_ID = l.LOV_ID');
			$this->db->join('user_account_details as uad', 'j.CREATED_BY = uad.UAM_ID');
			$this->db->where('app.USER_ID', $payload->USER_ID);
			if(isset($payload->STATUS) && !empty($payload->STATUS)){
				$this->db->where('app.STATUS', $payload->STATUS);
			}
			$sql = $this->db->get('');
			if($sql->num_rows() > 0){
				foreach ($sql->result() as $key => $value) {
					$this->load->model('Job_model');
					$employer_ratings = json_decode($this->Job_model->employerRatings($value->JOB_ID));
					if($employer_ratings->status == 'SUCCESS'){
						$sql->row($key)->EMPLOYER_RATINGS = $employer_ratings->payload;
					}else{
						$sql->row($key)->EMPLOYER_RATINGS = null;
					}
				}
				$response = array(
					'status' => 'SUCCESS',
					'message' => 'SUCCESS FETCHING DATA',
					'payload' => $sql->result()
				);
			}else{
				$response = array(
					'status' => 'ERROR',
					'message' => 'PENDING APPLICATION NOT FOUND!'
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
	public function changeApplicationStatus($payload){
		if($payload != null){
			#14 complete, 15 cancel
			$this->db->set('STATUS', $payload->STATUS);
			$this->db->where('APP_ID', $payload->APP_ID);
			$update = $this->db->update('applicant');
			if($this->db->affected_rows() > 0){
				$response = array(
					'status' => 'SUCCESS',
					'message' => 'SUCCESSFULLY CHANGED APPLICATION STATUS!'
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
				'message' => 'PLEASE CHECK YOUR DATA!'
			);
		}
		return json_encode($response);
	}
	public function fetchJobCompletedByID($payload){
		if($payload != null){
			$this->db->select('*');
			$this->db->from('applicant as app');
			$this->db->join('job as j', 'app.JOB_ID = j.JOB_ID', 'left');
			$this->db->where('app.STATUS', 15);
			$this->db->where('app.JOB_ID', $payload->JOB_ID);
			$this->db->where('app.USER_ID', $payload->APPLICANT_ID);
			$sql = $this->db->get('');
			if($sql->num_rows() > 0){
				$response = array(
					'status' => 'SUCCESS',
					'message' => 'SUCCESS FETCHING',
					'payload' => $sql->result()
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
	public function applicantRatings($user_id){
		$sql = $this->db->query("SELECT AVG(RATINGS) AS APPLICANT_RATINGS FROM applicant_ratings WHERE USER_ID = '".$user_id."'");
		if($sql->num_rows() > 0 ){
			$response = array(
				'status' => 'SUCCESS',
				'message' => 'SUCCESS FETCHING APPLICANT RATINGS',
				'payload' => $sql->row()->APPLICANT_RATINGS
			);
		}else{
			$response = array(
				'status' => 'ERROR',
				'message' => 'RATINGS NOT FOUND!'
			);
		}
		return json_encode($response);
	}
	public function fetchApplicationDetailsByID($payload){
		if($payload != null){
			$this->db->select('j.CREATED_BY AS EMPLOYER_ID, app.USER_ID, j.JOB_ID, j.JOB_RATE, j.JOB_DESC, j.CREATED_DATE, CONCAT(COALESCE(uad.UAD_FNAME, " "), " ",COALESCE(uad.UAD_MNAME," ")," ", COALESCE(uad.UAD_LNAME," ")) as APPLICANT_NAME, CONCAT(COALESCE(uad2.UAD_FNAME, " "), " ",COALESCE(uad2.UAD_MNAME," ")," ", COALESCE(uad2.UAD_LNAME," ")) as EMPLOYER_NAME, l.LOV_NAME');
			$this->db->from('applicant as app');
			$this->db->join('job as j', 'app.JOB_ID = j.JOB_ID', 'left');
			$this->db->join('user_account_details as uad', 'app.USER_ID = uad.UAM_ID', 'left');
			$this->db->join('user_account_details as uad2', 'j.CREATED_BY = uad2.UAM_ID', 'left');
			$this->db->join('lov as l', 'j.LOV_ID = l.LOV_ID', 'left');
			$this->db->where('app.APP_ID', $payload->APP_ID);
			$get = $this->db->get('');
			if($get->num_rows() > 0){
				//get employer ratings
				$this->load->model('Job_model');
				$employer_ratings = json_decode($this->Job_model->employerRatings($get->row()->JOB_ID));
				if($employer_ratings->status == 'SUCCESS'){
					$get->row()->EMPLOYER_RATINGS = $employer_ratings->payload;
				}else{
					$get->row()->EMPLOYER_RATINGS = null;
				}
				//get applicant ratings
				$applicant_ratings = json_decode($this->applicantRatings($get->row()->USER_ID));
				if($applicant_ratings->status == 'SUCCESS'){
					$get->row()->APPLICANT_RATINGS = $applicant_ratings->payload;
				}else{
					$get->row()->APPLICANT_RATINGS = null;
				}

				$response = array(
					'status' => 'SUCCESS',
					'message' => 'SUCCESS FETCHING DATA!',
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
	public function rateEmployer($payload){
		if($payload != null){
			$data = array();
			$required_param = 4;
			if(isset($payload->JOB_ID) && !empty($payload->JOB_ID)){
				$data = array_merge($data, array('JOB_ID' => $payload->JOB_ID));
				$required_param--;
			}
			if(isset($payload->USER_ID) && !empty($payload->USER_ID)){
				$data = array_merge($data, array('USER_ID' => $payload->USER_ID));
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
			if($required_param == 0){
				$data = array_merge($data, array('CREATED_DATE' => date('Y-m-d H:i:s')));
				$insert = $this->db->insert('employer_ratings', $data);
				if($insert){
					$response = array(
						'status' => 'SUCCESS',
						'message' => 'SUCCESSFULLY INSERTED RATE AND REVIEW OF EMPLOYER!',
						'payload' => $this->db->insert_id()
					);
				}else{
					$response = array(
						'status' => 'ERROR',
						'message' => 'ERROR INSERTING RATE AND REVIEW OF EMPLOYER!'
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
	public function fetchApplicantTotalRatingsAndReviewer($payload){
		if($payload != null){
			
			$this->db->select('CONCAT(COALESCE(uad.UAD_FNAME, " "), " ",COALESCE(uad.UAD_MNAME," ")," ", COALESCE(uad.UAD_LNAME," ")) as APPLICANT_NAME');
			$this->db->from('user_account_details as uad');
			$this->db->where('uad.UAM_ID', $payload->USER_ID);
			$applicant_name = $this->db->get('');
			if($applicant_name->num_rows() > 0){
				$applicant_ratings = json_decode($this->applicantRatings($payload->USER_ID));
				$total_ratings = '';
				if($applicant_ratings->status == 'SUCCESS'){
					$total_ratings = $applicant_ratings->payload;
				}else{
					$total_ratings = null;
				}
				$this->db->select('CONCAT(COALESCE(uad.UAD_FNAME, " "), " ",COALESCE(uad.UAD_MNAME," ")," ", COALESCE(uad.UAD_LNAME," ")) as REVIEWER_NAME, ar.CREATED_DATE, ar.REVIEW, ar.RATINGS');
				$this->db->from('user_account_details as uad');
				$this->db->from('applicant_ratings as ar',  'ar.CREATED_BY = uad.UAM_ID');
				$this->db->where('ar.USER_ID', $payload->USER_ID);
				$get = $this->db->get('');
				if($get->num_rows() > 0 ){
					$response = array(
						'status' => 'SUCCESS',
						'message' => 'SUCCESSFULLY FETCHED DATA!',
						'job_id' => $payload->JOB_ID,
						'user_id' => $payload->USER_ID,
						'applicant_name' => $applicant_name->row()->APPLICANT_NAME,
						'total_ratings' => $total_ratings,
						'payload' => $get->result()
					);
				}else{
					$response = array(
						'status' => 'SUCCESS',
						'message' => 'SUCCESSFULLY FETCHED DATA!',
						'job_id' => $payload->JOB_ID,
						'user_id' => $payload->USER_ID,
						'applicant_name' => $applicant_name->row()->APPLICANT_NAME,
						'total_ratings' => $total_ratings,
						'payload' => 'NO REVIWER FOUND!'
					);
				}
			}else{
				$response = array(
					'status' => 'ERROR',
					'message' => 'APPLICANT DETAILS CANNOT BE FOUND!'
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
	public function sendOTP($payload){

		$fourdigitrandom = rand(1000,9999); 
		$data = array('PR_EMAIL' =>$payload->EMAIL, 'PR_OTP' => $fourdigitrandom, 'CREATED_DATE' => date('Y-m-d H:i:s'));
		$insert = $this->db->insert('password_recovery', $data);
		if($insert){
			$this->db->select('CONCAT(COALESCE(uad.UAD_FNAME, " "), " ",COALESCE(uad.UAD_MNAME," ")," ", COALESCE(uad.UAD_LNAME," ")) as USER_NAME');
			$this->db->from('user_account_main as uam');
			$this->db->join('user_account_details uad', 'uam.UAM_ID = uad.UAM_ID');
			$this->db->where('uam.UAM_EMAIL', $payload->EMAIL);
			$user_name = $this->db->get('');
			if($user_name->num_rows() > 0){
				$config = Array(
					'protocol' => 'smtp',
					'smtp_host' => 'ssl://smtp.googlemail.com',
					'smtp_port' => 465,
					'smtp_user' => 'dokyumento.developers@gmail.com',
					'smtp_pass' => 'p@ssw0rd2018!',
					'mailtype' => 'html',
					'charset' => 'iso-8859-1'
				);
				$this->load->library('email', $config);
				$this->email->set_newline("\r\n");

				$this->email->from('dokyumento.developers@gmail.com', 'Niche Devs');
				$this->email->to($payload->EMAIL);
				$this->email->subject('Your OTP');


				

			    $body  = file_get_contents('application/views/templates/header-template.html');
			    $body .= "<div id='body-container'>
			    				<h3>Hello, ".$user_name->row()->USER_NAME."</h3>";
			    $body .=  "Here's your generated OTP ".$fourdigitrandom." .Use this code to recover your account!";
				$body .= file_get_contents('application/views/templates/footer-template.html');
			    			
				$this->email->message($body);
				$result = $this->email->send();
				if($result){
					$response = array(
						'status' => 'SUCCESS',
						'message' => 'EMAIL SENT'
					);
				}else{
					$response = array(
						'status' => 'ERROR',
						'message' => 'EMAIL NOT SENT'
					);
				}
			}else{
				$response = array(
					'status' => 'ERROR',
					'message' => 'EMAIL NOT FOUND!'
				);
			}
		}else{
			$response = array(
				'status' => 'ERROR',
				'message' => 'ERROR GENERATING OTP'
			);
		}	
		return json_encode($response);
	}
	public function checkOTP($payload){
		if($payload != null){
			$required_param = 2;
			if(isset($payload->OTP) && !empty($payload->OTP)){
				$required_param--;
			}
			if(isset($payload->EMAIL) && !empty($payload->EMAIL)){
				$required_param--;
			}
			if($required_param == 0){
				$this->db->where('PR_EMAIL', $payload->EMAIL);
				$this->db->where('PR_OTP', $payload->OTP);
				$this->db->where('STATUS', 1);
				$this->db->order_by('PR_ID', 'desc');
				$this->db->limit(1);
				$check = $this->db->get('password_recovery');
				if($check->num_rows() > 0){
					$this->db->reconnect();
					$this->db->set('STATUS', 2);
					$this->db->where('PR_ID', $check->row()->PR_ID);
					$update = $this->db->update('password_recovery');
					if($this->db->affected_rows() > 0){
						$response = array(
							'status' => 'SUCCESS',
							'message' => 'OTP MATCHED!'
						);
					}else{
						$response = array(
							'status' => 'ERROR',
							'message' => 'ERROR UPDATING OTP STATUS!'
						);
					}
				}else{
					$response = array(
						'status' => 'ERROR',
						'message' => 'OTP NOT FOUND!'
					);
				}

			}else{
				$response = array(
					'status' => 'ERROR',
					'message' => 'ALL FIELDS ARE REQURIED!'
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