<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Chat_model extends CI_Model {
	public function insertChat($payload){
		if($payload != null){
			$data = array();
			$required_param = 3;
			if(isset($payload->CHAT_ID) && !empty($payload->CHAT_ID)){
				$data = array_merge($data, array('CHAT_ID' => $payload->CHAT_ID));
				$required_param--;
			}
			if(isset($payload->MESSAGE_FROM) && !empty($payload->MESSAGE_FROM)){
				$data = array_merge($data, array('MESSAGE_FROM' => $payload->MESSAGE_FROM));
				$required_param--;
			}
			if(isset($payload->MESSAGE_TO) && !empty($payload->MESSAGE_TO)){
				$data = array_merge($data, array('MESSAGE_TO' => $payload->MESSAGE_TO));
				$required_param--;
			}
			if(isset($payload->MESSAGE_CONTENT) && !empty($payload->MESSAGE_CONTENT)){
				$data = array_merge($data, array('MESSAGE_CONTENT' => $payload->MESSAGE_CONTENT));
				$required_param--;
			}
			if($required_param == 0){
				$data = array_merge($data, array('CREATED_DATE' => date('Y-m-d H:i:s')));
				$insert = $this->db->insert('conversation', $data);
				if($insert){
					$response = array(
						'status' => 'SUCCESS',
						'message' => 'SUCCESSFULLY INSERTED CONVERSATION',
						'payload' => $this->db->insert_id()
					);
				}else{
					$response = array(
						'status' => 'ERROR',
						'message' => 'ERROR INSERTING CONVERSATION'
					);
				}
			}else{
				$response = array(
					'status' => 'ERROR',
					'message' => 'ALL FIELDS ARE REQUIRED!'
				);
			}
		}else{
			$response = array(
				'status' => 'ERROR',
				'message' => 'PLEASE CHECK YOUR DATA!'
			);
		}
		return json_encode($response);
	}
	public function fetchConversationByJobID($payload){
		if(isset($payload->JOB_ID) && !empty($payload->JOB_ID)){
			$this->db->select("*");
			$this->db->where("JOB_ID", $payload->JOB_ID);
			$this->db->where_not_in("STATUS", array(2,19,20));
			$this->db->order_by("CONVO_ID", "asc");
			$get = $this->db->get('conversation');
			/*if(){

			}else{
				
			}*/
		}else{
			$response = array(
				'status' => 'ERROR',
				'message' => 'PLEASE CHECK YOUR DATA!'
			);
		}
		return json_encode($response);
	}
	public function generateConversationID(){
		$this->db->select('CHAT_ID');
		$this->db->order_by('CHAT_ID', 'desc');
		$this->db->limit(1);
		$sql = $this->db->get('conversation');
		if($sql->num_rows() > 0){
			$response = array(
				'status' => 'SUCCESS',
				'message' => 'FRESH DATABASE',
				'payload' => $sql->row()->CHAT_ID+1
			);
		}else{
			$response = array(
				'status' => 'SUCCESS',
				'message' => 'FRESH DATABASE',
				'payload' => 1
			);
		}
		return json_encode($response);
	}
	public function checkIFnewConversation($payload){
		$this->db->where('MESSAGE_FROM', $payload->MESSAGE_FROM);
		$this->db->or_where('MESSAGE_FROM',$payload->MESSAGE_TO);
		$this->db->where('MESSAGE_TO', $payload->MESSAGE_TO);
		$this->db->or_where('MESSAGE_TO',$payload->MESSAGE_FROM);
		$this->db->limit(1);
		$get = $this->db->get('conversation');
		if($get->num_rows() > 0){
			$insertChat= json_decode($this->insertChat((object)array('MESSAGE_FROM' =>$payload->MESSAGE_FROM, 'MESSAGE_TO' => $payload->MESSAGE_TO, 'CHAT_ID' =>$get->row()->CHAT_ID )));
			if($insertChat->status == 'SUCCESS'){
				$response = array(
					'status' => 'SUCCESS',
					'message' => 'CONTINUE THE CONVERSATION'
				);
			}else{
				$response = $insertChat;

			}
		}else{
			$test = json_decode($this->generateConversationID());
			if($test->status == 'SUCCESS'){
				$insertChat= json_decode($this->insertChat((object)array('MESSAGE_FROM' =>$payload->MESSAGE_FROM, 'MESSAGE_TO' => $payload->MESSAGE_TO, 'CHAT_ID' =>$test->payload )));
				if($insertChat->status == 'SUCCESS'){
					$response = $insertChat;
				}else{
					$response = $insertChat;

				}
			}
		}
		return json_encode($response);
	}
	public function fetchConverSationByUserID($payload){
		if($payload != null){
			$get = $this->db->query('SELECT DISTINCT(CHAT_ID) FROM conversation WHERE MESSAGE_FROM = "'.$payload->USER_ID.'" 
				UNION
				SELECT DISTINCT(CHAT_ID) FROM conversation WHERE MESSAGE_TO = "'.$payload->USER_ID.'"');
			if($get->num_rows() > 0){
				$data = array();
				foreach ($get->result() as $key => $value) {
					$this->db->select("*");
					$this->db->where("CHAT_ID", $value->CHAT_ID);
					$this->db->order_by('CONVO_ID', 'DESC');
					$this->db->limit(1);
					$get = $this->db->get('conversation');
					if($get->num_rows() > 0){
						array_push($data, $get->row());
					}
				}
				$response = array(
					'status' => 'SUCCESS',
					'message' => 'SUCCESS FETCHING',
					'payload' => $data
				);
			}else{
				$response = array(
					'status' => 'ERROR',
					'message' => 'MESSAGE NOT FOUND!'
				);
			}
		}else{
			$response = array(
				'status' => 'ERROR',
				'message' => 'PLEASE CHECK YOUR DATA!'
			);
		}
		return json_encode($response);
	}
	public function fetchConversationByChatID($payload){
		if($payload->CHAT_ID != null){
			$get = $this->db->get_where('conversation', array('CHAT_ID' => $payload->CHAT_ID));
			if($get->num_rows() > 0){
				$response = array(
					'status' => 'SUCCESS',
					'message' => 'SUCCESSFULLY FETCHED CONVERSATION',
					'payload' => $get->result()
				);
			}else{
				$response = array(
					'status' => 'ERROR',
					'message' => 'DATA NOT FOUND!'
				);
			}
		}else{
			$response = array(
				'status' => 'ERROR',
				'message' => 'PLEASE CHECK YOUR DATA!'
			);
		}
		return json_encode($response);
	}
	public function markAsRead($payload){
		if($payload->CONVO_ID != null){
			$this->db->set('MARK_AS_READ', 2);
			$this->db->set('DATE_OPEN', date('Y-m-d H:i:s'));
			$this->db->where('CONVO_ID', $payload->CONVO_ID);
			$update = $this->db->update('conversation');
			if($update){
				$response = array(
					'status' => 'SUCCESS',
					'message' => 'SUCCESSFULLY UPDATED DATA!'
				);
			}else{
				$response = array(
					'status' => 'ERROR',
					'message' => 'ERROR UPDATING DATA!'
				);
			}
		}else{
			$response = array(
				'status' => 'ERROR',
				'message' => 'PLEASE CHECK YOUR DATA!'
			);
		}
		return json_encode($response);
	}
}