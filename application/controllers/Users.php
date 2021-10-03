<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use chriskacerguis\RestServer\RestController;

class Users extends CI_Controller {

    public function isActive()
	{
		$payload = json_decode(file_get_contents('php://input'));
		echo $this->Users_model->isActive($payload);
	}

	public function UpdateUserByEmail()
	{
		$payload = json_decode(file_get_contents('php://input'));
		echo $this->Users_model->UpdateUserByEmail($payload);
	}

	public function AddUser()
	{
		$payload = json_decode(file_get_contents('php://input'));
		echo $this->Users_model->AddUser($payload);
	}	

	public function checkUserEmailExist()
	{
		$payload = json_decode(file_get_contents('php://input'));
		echo $this->Users_model->checkUserEmailExist($payload);
	}	

	public function doLogout()
	{
		$payload = json_decode(file_get_contents('php://input'));
		echo $this->Users_model->doLogout($payload);
	}
}