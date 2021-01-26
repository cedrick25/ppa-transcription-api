<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Job extends CI_Controller {
	function __construct() {
        parent::__construct();
        $this->load->helper('form');
        header('Access-Control-Allow-Origin: *');
		header('Access-Control-Allow-Methods: GET, POST');
		header("Access-Control-Allow-Headers: X-Requested-With");
    }
	public function postAJobImmediateAndScheduled(){
		$payload = json_decode(file_get_contents('php://input'));
		echo $this->Job_model->postAJobImmediateAndScheduled($payload);
	}
	public function changeJobToActive(){
		echo $this->Job_model->changeJobToActive();
	}
	public function changeJobToDeactive(){
		echo $this->Job_model->changeJobToDeactive();
	}
	public function fetchAvailableJobs(){
		echo $this->Job_model->fetchAvailableJobs();
	}
	public function upsertLov()
	{
		$payload = json_decode(file_get_contents('php://input'));
		echo $this->Job_model->upsertLov($payload);
	}
	public function fetchJobByID(){
		$payload = json_decode(file_get_contents('php://input'));
		echo $this->Job_model->fetchJobByID($payload);
	}
	public function fetchEmployerTotalRatingsAndReviewer(){
		$payload = json_decode(file_get_contents('php://input'));
		echo $this->Job_model->fetchEmployerTotalRatingsAndReviewer($payload);
	}
	public function fetchAllJobPostByUserID(){
		$payload = json_decode(file_get_contents('php://input'));
		echo $this->Job_model->fetchAllJobPostByUserID($payload);
	}
	public function fetchAllApplicantByJobID(){
		$payload = json_decode(file_get_contents('php://input'));
		echo $this->Job_model->fetchAllApplicantByJobID($payload);
	}
	public function fetchAllApproveApplicant(){
		$payload = json_decode(file_get_contents('php://input'));
		echo $this->Job_model->fetchAllApproveApplicant($payload);
	}
	public function rateApplicant(){
		$payload = json_decode(file_get_contents('php://input'));
		echo $this->Job_model->rateApplicant($payload);
	}
}