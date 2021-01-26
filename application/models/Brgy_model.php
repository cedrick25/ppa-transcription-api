<?php
defined('BASEPATH') OR exit('No direct script access allowed');
header("Access-Control-Allow-Origin: *");
class Brgy_model extends CI_Model {
	public function fetchAll(){
		$this->db->select("br.bldg_rid, br.bldg_number_id, bn.bldg_number, br.bldg_floor_id, bf.bldg_floor_number, br2.bldg_r_id, br2.bldg_unit_id, bu.bldg_unit_number");
		$this->db->from("bldg_relationship as br");
		$this->db->join("bldg_relationship_2 as br2", "br2.bldg_rid = br.bldg_rid", "left");
		$this->db->join("bldg_number as bn", "bn.bldg_number_id = br.bldg_number_id", "left");
		$this->db->join("bldg_floor as bf", "bf.bldg_floor_id = br.bldg_floor_id", "left");
		$this->db->join("bldg_unit as bu", "bu.bldg_unit_id = br2.bldg_unit_id", "left");
		$get = $this->db->get("");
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
		return json_encode($response);
	}
	public function countAllResidence(){
		$this->db->select("*");
		$this->db->from("bldg_person");
		$get = $this->db->get("");
		if($get->num_rows() > 0){
			$response = array(
				'status' => 'SUCCESS',
				'message' => 'SUCCESSFULLY FETCHED DATA!',
				'payload' => count($get->result())
			);
		}else{
			$response = array(
				'status' => 'ERROR',
				'message' => 'DATA NOT FOUND!'
			);
		}
		return json_encode($response);
	}
	public function fetchAllPerson(){
		$this->db->select("bldg_person_id, bldg_r_id, bldg_person_fname, bldg_person_mname, bldg_person_lname, bldg_person_suffix, ");
		$this->db->from("bldg_person");
		$get = $this->db->get("");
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
		return json_encode($response);
	}
	public function fetchBuildingById($payload){
		$this->db->select("br.bldg_rid, br.bldg_number_id, bn.bldg_number, br.bldg_floor_id, bf.bldg_floor_number, br2.bldg_r_id, br2.bldg_unit_id, bu.bldg_unit_number");
		$this->db->from("bldg_relationship as br");
		$this->db->join("bldg_relationship_2 as br2", "br2.bldg_rid = br.bldg_rid", "left");
		$this->db->join("bldg_number as bn", "bn.bldg_number_id = br.bldg_number_id", "left");
		$this->db->join("bldg_floor as bf", "bf.bldg_floor_id = br.bldg_floor_id", "left");
		$this->db->join("bldg_unit as bu", "bu.bldg_unit_id = br2.bldg_unit_id", "left");
		$this->db->where('br.bldg_number_id', $payload->BLDG_NO);
		$get = $this->db->get("");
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
		return json_encode($response);
	}
	public function fetchBuildingAndFloorByID($payload){
		$this->db->select("br.bldg_rid, br.bldg_number_id, bn.bldg_number, br.bldg_floor_id, bf.bldg_floor_number, br2.bldg_r_id, br2.bldg_unit_id, bu.bldg_unit_number");
		$this->db->from("bldg_relationship as br");
		$this->db->join("bldg_relationship_2 as br2", "br2.bldg_rid = br.bldg_rid", "left");
		$this->db->join("bldg_number as bn", "bn.bldg_number_id = br.bldg_number_id", "left");
		$this->db->join("bldg_floor as bf", "bf.bldg_floor_id = br.bldg_floor_id", "left");
		$this->db->join("bldg_unit as bu", "bu.bldg_unit_id = br2.bldg_unit_id", "left");
		$this->db->where('br.bldg_number_id', $payload->BLDG_NO);
		$this->db->where('bf.bldg_floor_id', $payload->BLDG_FL);
		$get = $this->db->get("");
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
		return json_encode($response);
	}
	public function fetchPersonBybldg_r_id($payload){
		$this->db->select("bp.*");
		// $this->db->select("bp.bldg_person_id, bldg_person_fname, bldg_person_mname, bldg_person_lname, bldg_person_suffix, bldg_person_email, bldg_person_address, bldg_person_contact_number");
		$this->db->from("bldg_person as bp");
		$this->db->where('bp.bldg_r_id', $payload->BLDG_UNIT);
		$get = $this->db->get("");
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
		return json_encode($response);
	}
	public function fetchPersonById($payload){
		$this->db->select("bp.*");
		$this->db->from("bldg_person as bp");
		$this->db->where('bp.bldg_person_id', $payload->PERSON_ID);
		$get = $this->db->get("");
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
		return json_encode($response);
	}
	public function fetchPersonByLastname($payload){
		$this->db->select("bp.*");
		$this->db->from("bldg_person as bp");
		$this->db->where('bp.bldg_person_lname', $payload->bldg_person_lname);
		$get = $this->db->get("");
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
		return json_encode($response);
	}
	public function fetchHistoryLog(){
		$this->db->select("h.*, p.bldg_person_fname, p.bldg_person_mname, p.bldg_person_lname, p.bldg_person_suffix");
		$this->db->from("bldg_history_log as h");
		$this->db->join("bldg_person as p", "h.bldg_person_id = p.bldg_person_id");
		$this->db->order_by("h.history_id","desc");

		$get = $this->db->get("");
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
		return json_encode($response);
	}
	public function fetchAnnouncement(){
		$this->db->select("*");
		$this->db->from("announcement");
		$this->db->order_by("ann_id","desc");

		$get = $this->db->get("");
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
		return json_encode($response);
	}
	public function insertHistoryLog($payload){
	
		$data = array(
			'bldg_person_id' => $payload->bldg_person_id,
			'type' => $payload->type,
		);
		$this->db->insert('bldg_history_log', $data);
		
		$response = array('status' => 'SUCCESS',
                        'message' => 'Data Insertion Successful',
						'payload' => $this->db->insert_id()
		);
								
		echo json_encode($response);
	}
	public function insert_announcement($payload){
	
		$data = array(
			'ann_subject' => $payload->ann_subject,
			'ann_description' => $payload->ann_description,
		);
		$this->db->insert('announcement', $data);
		
		$response = array('status' => 'SUCCESS',
                        'message' => 'Data Insertion Successful',
						'payload' => $this->db->insert_id()
		);
								
		echo json_encode($response);
	}
	public function CountPersonBybldg_r_id($payload){
		$this->db->select("bp.bldg_person_id");
		$this->db->from("bldg_person as bp");
		$this->db->where('bp.bldg_r_id', $payload->BLDG_ID);
		$get = $this->db->get("");
		if($get->num_rows() > 0){
			$response = array(
				'status' => 'SUCCESS',
				'message' => 'SUCCESSFULLY FETCHED DATA!',
				'payload' => count($get->result())
			);
		}else{
			$response = array(
				'status' => 'ERROR',
				'message' => 'DATA NOT FOUND!'
			);
		}
		return json_encode($response);
	}
	public function CountAllBldgMember($payload){
		$this->db->select("bn.bldg_number, br.bldg_number_id, brr.bldg_rid");
		$this->db->from("bldg_number as bn");
		$this->db->join("bldg_relationship as br", "br.bldg_number_id = bn.bldg_number_id");
		$this->db->join("bldg_relationship_2 as brr", "brr.bldg_rid = br.bldg_rid");
		$this->db->join("bldg_person as bp", "bp.bldg_r_id = brr.bldg_r_id","right");
		$this->db->where('bn.bldg_number_id', $payload->BLDG_NO);
		$get = $this->db->get("");
		if($get->num_rows() > 0){
			$response = array(
				'status' => 'SUCCESS',
				'message' => 'SUCCESSFULLY FETCHED DATA!',
				// 'payload' => $get->result()
				'payload' => count($get->result())
			);
		}else{
			$response = array(
				'status' => 'ERROR',
				'message' => 'DATA NOT FOUND!'
			);
		}
		return json_encode($response);
	}
	public function upsertResidenceDetails($payload){

		if($payload != null){
			switch ($payload->METHOD) {
				case 'insert':
					$data = array();
					$required_param = 0;
					$this->db->where('bldg_person_email', $payload->bldg_person_email);
					$checkEmailIfExisting = $this->db->get('bldg_person');
					if($checkEmailIfExisting->num_rows() > 0 ){
						$response = array(
							'status' => 'ERROR',
							'message' => 'EMAIL ALREADY EXISTING!'
						);
						return json_encode($response);
						exit();
					}
					if(isset($payload->bldg_person_email) && !empty($payload->bldg_person_email)){
						$data = array_merge($data, array('bldg_person_email' => $payload->bldg_person_email));
						// $required_param--;
					}
					if(isset($payload->bldg_r_id) && !empty($payload->bldg_r_id)){
						$data = array_merge($data, array('bldg_r_id' => $payload->bldg_r_id));
					}
					if(isset($payload->bldg_person_fname) && !empty($payload->bldg_person_fname)){
						$data = array_merge($data, array('bldg_person_fname' => $payload->bldg_person_fname));
					}
					if(isset($payload->bldg_person_mname) && !empty($payload->bldg_person_mname)){
						$data = array_merge($data, array('bldg_person_mname' => $payload->bldg_person_mname));
					}
					if(isset($payload->bldg_person_lname) && !empty($payload->bldg_person_lname)){
						$data = array_merge($data, array('bldg_person_lname' => $payload->bldg_person_lname));
					}
					if(isset($payload->bldg_person_suffix) && !empty($payload->bldg_person_suffix)){
						$data = array_merge($data, array('bldg_person_suffix' => $payload->bldg_person_suffix));
					}
					if(isset($payload->bldg_person_address) && !empty($payload->bldg_person_address)){
						$data = array_merge($data, array('bldg_person_address' => $payload->bldg_person_address));
					}
					if(isset($payload->bldg_person_contact_number) && !empty($payload->bldg_person_contact_number)){
						$data = array_merge($data, array('bldg_person_contact_number' => $payload->bldg_person_contact_number));
					}
					if(isset($payload->bldg_place_of_birth) && !empty($payload->bldg_place_of_birth)){
						$data = array_merge($data, array('bldg_place_of_birth' => $payload->bldg_place_of_birth));
					}
					if(isset($payload->bldg_date_of_birth) && !empty($payload->bldg_date_of_birth)){
						$data = array_merge($data, array('bldg_date_of_birth' => $payload->bldg_date_of_birth));
					}
					if(isset($payload->bldg_sex) && !empty($payload->bldg_sex)){
						$data = array_merge($data, array('bldg_sex' => $payload->bldg_sex));
					}
					if(isset($payload->bldg_civil_status) && !empty($payload->bldg_civil_status)){
						$data = array_merge($data, array('bldg_civil_status' => $payload->bldg_civil_status));
					}
					if(isset($payload->bldg_citizenship) && !empty($payload->bldg_citizenship)){
						$data = array_merge($data, array('bldg_citizenship' => $payload->bldg_citizenship));
					}
					if(isset($payload->bldg_occupation) && !empty($payload->bldg_occupation)){
						$data = array_merge($data, array('bldg_occupation' => $payload->bldg_occupation));
					}
					if($required_param == 0){
						$insert = $this->db->insert('bldg_person', $data);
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
				case 'update':
					$data = array();
					$required_param = 0;
					// $this->db->where('bldg_person_email', $payload->bldg_person_email);
					// $checkEmailIfExisting = $this->db->get('bldg_person');
					// if($checkEmailIfExisting->num_rows() > 0 ){
					// 	$response = array(
					// 		'status' => 'ERROR',
					// 		'message' => 'EMAIL ALREADY EXISTING!'
					// 	);
					// 	return json_encode($response);
					// 	exit();
					// }
					if(isset($payload->bldg_person_email) && !empty($payload->bldg_person_email)){
						$data = array_merge($data, array('bldg_person_email' => $payload->bldg_person_email));
						// $required_param--;
					}
					if(isset($payload->bldg_r_id) && !empty($payload->bldg_r_id)){
						$data = array_merge($data, array('bldg_r_id' => $payload->bldg_r_id));
					}
					if(isset($payload->bldg_person_fname) && !empty($payload->bldg_person_fname)){
						$data = array_merge($data, array('bldg_person_fname' => $payload->bldg_person_fname));
					}
					if(isset($payload->bldg_person_mname) && !empty($payload->bldg_person_mname)){
						$data = array_merge($data, array('bldg_person_mname' => $payload->bldg_person_mname));
					}
					if(isset($payload->bldg_person_lname) && !empty($payload->bldg_person_lname)){
						$data = array_merge($data, array('bldg_person_lname' => $payload->bldg_person_lname));
					}
					if(isset($payload->bldg_person_suffix) && !empty($payload->bldg_person_suffix)){
						$data = array_merge($data, array('bldg_person_suffix' => $payload->bldg_person_suffix));
					}
					if(isset($payload->bldg_person_address) && !empty($payload->bldg_person_address)){
						$data = array_merge($data, array('bldg_person_address' => $payload->bldg_person_address));
					}
					if(isset($payload->bldg_person_contact_number) && !empty($payload->bldg_person_contact_number)){
						$data = array_merge($data, array('bldg_person_contact_number' => $payload->bldg_person_contact_number));
					}
					if(isset($payload->bldg_place_of_birth) && !empty($payload->bldg_place_of_birth)){
						$data = array_merge($data, array('bldg_place_of_birth' => $payload->bldg_place_of_birth));
					}
					if(isset($payload->bldg_date_of_birth) && !empty($payload->bldg_date_of_birth)){
						$data = array_merge($data, array('bldg_date_of_birth' => $payload->bldg_date_of_birth));
					}
					if(isset($payload->bldg_sex) && !empty($payload->bldg_sex)){
						$data = array_merge($data, array('bldg_sex' => $payload->bldg_sex));
					}
					if(isset($payload->bldg_civil_status) && !empty($payload->bldg_civil_status)){
						$data = array_merge($data, array('bldg_civil_status' => $payload->bldg_civil_status));
					}
					if(isset($payload->bldg_citizenship) && !empty($payload->bldg_citizenship)){
						$data = array_merge($data, array('bldg_citizenship' => $payload->bldg_citizenship));
					}
					if(isset($payload->bldg_occupation) && !empty($payload->bldg_occupation)){
						$data = array_merge($data, array('bldg_occupation' => $payload->bldg_occupation));
					}
					if($required_param == 0){

						$this->db->where('bldg_person_id', $payload->bldg_person_id);
						$update = $this->db->update('bldg_person', $data);
						if($update){	
							$response = array(
								'status' => 'SUCCESS',
								'message' => 'SUCCESS UPDATING USER ACCOUNTS!',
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
