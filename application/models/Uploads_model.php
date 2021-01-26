<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Uploads_model extends CI_Model {
	public function updateAvatar($UAD_AVATAR,$UAM_ID,$LASTMODIFIED_BY){
		$data = array(
	        'UAD_AVATAR' => $UAD_AVATAR,
	        'LASTMODIFIED_BY' => $LASTMODIFIED_BY,
	        'LASTMODIFIED_DATE' => date('Y-m-d H:i:s')
		);
					// IF REQUEST HAS EMPTY
		if(empty($UAD_AVATAR) or empty($UAM_ID) or empty($LASTMODIFIED_BY)):

		    $response = array(
			"status" => "FAILED",
			"message" => "All Request are required"
			);
			return json_encode($response);	

		else:	
			$this->db->where('UAM_ID', $UAM_ID);
			$this->db->update('user_account_details', $data); 
		endif;
		 $response = array(
			"status" => "SUCCESS",
			"message" => "User_details avatar is Updated",
			"payload" => array(
				'UAM_ID' => $UAM_ID
				));
		return json_encode($response);

	}
}