<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Budget_api extends CI_Controller {
	function __construct() {
        parent::__construct();
      	$this->load->helper('form');
        header('Access-Control-Allow-Origin: *');
		header('Access-Control-Allow-Methods: GET, POST');
		header("Access-Control-Allow-Headers: X-Requested-With");
    }
	public function upsertBudgetYear(){
		$payload = json_decode(file_get_contents('php://input'));
		echo $this->Budget_model->upsertBudgetYear($payload);
	}
	public function upsertAccount(){
		$payload = json_decode(file_get_contents('php://input'));
		echo $this->Budget_model->upsertAccount($payload);
	}
	public function upsertBudgetAllotted(){
		$payload = json_decode(file_get_contents('php://input'));
		echo $this->Budget_model->upsertBudgetAllotted($payload);
	}
	public function upsertExpenseEntry(){
		$payload = json_decode(file_get_contents('php://input'));
		echo $this->Budget_model->upsertExpenseEntry($payload);
	}
	public function upsertExpenseTable(){
		$payload = json_decode(file_get_contents('php://input'));
		echo $this->Budget_model->upsertExpenseTable($payload);
	}
	public function fetchReport(){
		$payload = json_decode(file_get_contents('php://input'));
		echo $this->Budget_model->fetchReport($payload);
	}
}
