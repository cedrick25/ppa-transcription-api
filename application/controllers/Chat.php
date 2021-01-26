<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Chat extends CI_Controller {
	function __construct() {
        parent::__construct();
        $this->load->helper('form');
        header('Access-Control-Allow-Origin: *');
		header('Access-Control-Allow-Methods: GET, POST');
		header("Access-Control-Allow-Headers: X-Requested-With");
    }
    public function insertChat(){
    	$payload = json_decode(file_get_contents('php://input'));
    	echo $this->Chat_model->insertChat($payload);
    }
    public function fetchConversationByJobID(){
    	$payload = json_decode(file_get_contents('php://input'));
    	echo $this->Chat_model->fetchConversationByJobID($payload);
    }
    public function checkIFnewConversation(){
        $payload = json_decode(file_get_contents('php://input'));
        echo $this->Chat_model->checkIFnewConversation($payload);
    }
    public function fetchConverSationByUserID(){
        $payload = json_decode(file_get_contents('php://input'));
        echo $this->Chat_model->fetchConverSationByUserID($payload);
    }
    public function fetchConversationByChatID(){
        $payload = json_decode(file_get_contents('php://input'));
        echo $this->Chat_model->fetchConversationByChatID($payload);
    }
    public function markAsRead(){
        $payload = json_decode(file_get_contents('php://input'));
        echo $this->Chat_model->markAsRead($payload);
    }
}