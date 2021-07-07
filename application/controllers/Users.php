<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use chriskacerguis\RestServer\RestController;

class Users extends RestController {

    public function isActive_post()
	{
		$payload = json_decode(file_get_contents('php://input'));
		echo $this->Users_model->isActive($payload);
	}


	public function UpdateUserByEmail_post()
	{
		$payload = json_decode(file_get_contents('php://input'));
		echo $this->Users_model->UpdateUserByEmail($payload);
	}


	public function AddUser_post()
	{
		$payload = json_decode(file_get_contents('php://input'));
		echo $this->Users_model->AddUser($payload);
	}	


	public function doLogout()
	{
		$payload = json_decode(file_get_contents('php://input'));
		echo $this->Users_model->doLogout($payload);
	}
}