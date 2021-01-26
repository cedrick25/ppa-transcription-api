<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Brgy extends CI_Controller {
	function __construct() {
        parent::__construct();
       	$this->load->helper('form');
        header('Access-Control-Allow-Origin: *');
		header('Access-Control-Allow-Methods: GET, POST');
		header("Access-Control-Allow-Headers: X-Requested-With");
    }
	public function fetchAll(){
		echo $this->Brgy_model->fetchAll();
	}
	public function fetchAllPerson(){
		echo $this->Brgy_model->fetchAllPerson();
	}
	public function countAllResidence(){
		echo $this->Brgy_model->countAllResidence();
	}
	public function fetchBuildingById(){
		$payload = json_decode(file_get_contents('php://input'));
		echo $this->Brgy_model->fetchBuildingById($payload);
	}
	public function fetchAnnouncement(){
		$payload = json_decode(file_get_contents('php://input'));
		echo $this->Brgy_model->fetchAnnouncement($payload);
	}
	public function fetchHistoryLog(){
		$payload = json_decode(file_get_contents('php://input'));
		echo $this->Brgy_model->fetchHistoryLog();
	}
	public function insertHistoryLog(){
		$payload = json_decode(file_get_contents('php://input'));
		echo $this->Brgy_model->insertHistoryLog($payload);
	}
	public function insert_announcement(){
		$payload = json_decode(file_get_contents('php://input'));
		echo $this->Brgy_model->insert_announcement($payload);
	}
	public function fetchBuildingAndFloorByID(){
		$payload = json_decode(file_get_contents('php://input'));
		echo $this->Brgy_model->fetchBuildingAndFloorByID($payload);
	}
	public function fetchPersonById(){
		$payload = json_decode(file_get_contents('php://input'));
		echo $this->Brgy_model->fetchPersonById($payload);
	}
	public function fetchPersonByLastname(){
		$payload = json_decode(file_get_contents('php://input'));
		echo $this->Brgy_model->fetchPersonByLastname($payload);
	}
	public function fetchPersonBybldg_r_id(){
		$payload = json_decode(file_get_contents('php://input'));
		echo $this->Brgy_model->fetchPersonBybldg_r_id($payload);
	}
	public function CountPersonBybldg_r_id(){
		$payload = json_decode(file_get_contents('php://input'));
		echo $this->Brgy_model->CountPersonBybldg_r_id($payload);
	}
	public function CountAllBldgMember(){
		$payload = json_decode(file_get_contents('php://input'));
		echo $this->Brgy_model->CountAllBldgMember($payload);
	}
	public function upsertResidenceDetails(){
		$payload = json_decode(file_get_contents('php://input'));
		echo $this->Brgy_model->upsertResidenceDetails($payload);
	}
}
