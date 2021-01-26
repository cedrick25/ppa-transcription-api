<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Uploads extends CI_Controller {
	function __construct() {
        parent::__construct();
        $this->load->helper('form');
        header('Access-Control-Allow-Origin: *');
		header('Access-Control-Allow-Methods: GET, POST');
		header("Access-Control-Allow-Headers: X-Requested-With");
    }
	public function uploadAvatar(){
		$dir = "uploads/profile_picture/";
		$UAD_AVATAR = $dir.$_FILES["image"]["name"];
		#chmod($dir, 0777); //change directory permissions
		move_uploaded_file($_FILES["image"]["tmp_name"], $UAD_AVATAR);
		echo  $this->Uploads_model->updateAvatar($UAD_AVATAR,$_POST['UAM_ID'],$_POST['LASTMODIFIED_BY']);
    	chmod($UAD_AVATAR, 0777); //changes the file permission
	}
}