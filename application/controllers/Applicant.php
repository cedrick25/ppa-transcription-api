<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Applicant extends CI_Controller {
	function __construct() {
        parent::__construct();
        $this->load->helper('form');
        header('Access-Control-Allow-Origin: *');
		header('Access-Control-Allow-Methods: GET, POST');
		header("Access-Control-Allow-Headers: X-Requested-With");
    }
	public function upsertJobPreference(){
		$payload = json_decode(file_get_contents('php://input'));
		echo $this->Applicant_model->upsertJobPreference($payload);
	}
	public function fetchJobPreferenceByUserID(){
		$payload = json_decode(file_get_contents('php://input'));
		echo $this->Applicant_model->fetchJobPreferenceByUserID($payload);
	}
	public function lookForAJob(){
		$payload = json_decode(file_get_contents('php://input'));
		echo $this->Applicant_model->lookForAJob($payload);
	}
	public function submitApplication(){
		$payload = json_decode(file_get_contents('php://input'));
		echo $this->Applicant_model->submitApplication($payload);
	}
	public function fetchApplicationByStatus(){
		$payload = json_decode(file_get_contents('php://input'));
		echo $this->Applicant_model->fetchApplicationByStatus($payload);
	}
	public function changeApplicationStatus(){
		$payload = json_decode(file_get_contents('php://input'));
		echo $this->Applicant_model->changeApplicationStatus($payload);
	}
	public function fetchJobCompletedByID(){
		$payload = json_decode(file_get_contents('php://input'));
		echo $this->Applicant_model->fetchJobCompletedByID($payload);
	}
	public function fetchApplicationDetailsByID(){
		$payload = json_decode(file_get_contents('php://input'));
		echo $this->Applicant_model->fetchApplicationDetailsByID($payload);
	}
	public function rateEmployer(){
		$payload = json_decode(file_get_contents('php://input'));
		echo $this->Applicant_model->rateEmployer($payload);
	}
	public function fetchApplicantTotalRatingsAndReviewer(){
		$payload = json_decode(file_get_contents('php://input'));
		echo $this->Applicant_model->fetchApplicantTotalRatingsAndReviewer($payload);
	}
	public function sendOTP(){
		$payload = json_decode(file_get_contents('php://input'));
		echo $this->Applicant_model->sendOTP($payload);
	}
	public function checkOTP(){
		$payload = json_decode(file_get_contents('php://input'));
		echo $this->Applicant_model->checkOTP($payload);
	}

}