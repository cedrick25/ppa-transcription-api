<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_types extends CI_Controller {
	function __construct() {
        parent::__construct();
       $this->load->helper('form');
        header('Access-Control-Allow-Origin: *');
		header('Access-Control-Allow-Methods: GET, POST');
		header("Access-Control-Allow-Headers: X-Requested-With");
    }
	// public function upsertUserTypes(){
	// 	$payload = json_decode(file_get_contents('php://input'));
	// 	echo $this->User_types_model->upsertUserTypes($payload);
	// }
	public function insertUsertTypes(){
		$payload = json_decode(file_get_contents('php://input'));
		echo $this->User_types_model->insertUsertTypes($payload);
	}
	public function fetchUsertypesByID(){
		$payload = json_decode(file_get_contents('php://input'));
		echo $this->User_types_model->fetchUsertypesByID($payload);
	}
	public function fetchAllUsertypes(){
		echo $this->User_types_model->fetchAllUsertypes();
	}

}
