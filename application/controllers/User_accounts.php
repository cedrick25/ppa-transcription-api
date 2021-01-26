<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_accounts extends CI_Controller {
	function __construct() {
        parent::__construct();
       $this->load->helper('form');
        header('Access-Control-Allow-Origin: *');
		header('Access-Control-Allow-Methods: GET, POST');
		header("Access-Control-Allow-Headers: X-Requested-With");
    }
	public function upsertUserAccount(){
		$payload = json_decode(file_get_contents('php://input'));
		echo $this->User_accounts_model->upsertUserAccount($payload);
	}
	public function upsertUserAccountDetails(){
		$payload = json_decode(file_get_contents('php://input'));
		echo $this->User_accounts_model->upsertUserAccountDetails($payload);
	}
	public function loginThruCredentials(){
		$payload = json_decode(file_get_contents('php://input'));
		echo $this->User_accounts_model->loginThruCredentials($payload);
	}
	public function forgotPassword(){
		$payload = json_decode(file_get_contents('php://input'));
		echo $this->User_accounts_model->forgotPassword($payload);
	}

}
