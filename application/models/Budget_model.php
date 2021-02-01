<?php
defined('BASEPATH') OR exit('No direct script access allowed');
header("Access-Control-Allow-Origin: *");
class Budget_model extends CI_Model {
	public function upsertBudgetYear($payload){
		if($payload != null){
			switch ($payload->METHOD) {
				case 'insert':
					$data = array();
					$required_param = 1;

					if(isset($payload->budget_year_NAME) && !empty($payload->budget_year_NAME)){
						$data = array_merge($data, array('budget_year_NAME' => $payload->budget_year_NAME));
						$required_param--;
					}
					if($required_param == 0){
						$insert = $this->db->insert('budget_year', $data);
						if($insert){
							$response = array(
								'status' => 'SUCCESS',
								'message' => 'SUCCESSFULLY SUBMITTED DATA'
							);
						}else{
							$response = array(
								'status' => 'ERROR',
								'message' => 'ERROR INSERTING DATA'
							);
						}
					}else{
						$response = array(
							'status' => 'ERROR',
							'message' => 'ALL FIELDS ARE REQUIRED!'
						);
					}

				break;

				case 'update':
					$required_param = 2;

					if(isset($payload->budget_year_ID) && !empty($payload->budget_year_ID)){
						$this->db->where('budget_year_ID', $payload->budget_year_ID);
						$required_param--;
					}
					if(isset($payload->budget_year_NAME) && !empty($payload->budget_year_NAME)){
						$this->db->set('budget_year_NAME', $payload->budget_year_NAME);
						$required_param--;
					}

					if($required_param == 0){
						$insert = $this->db->update('budget_year');
						if($insert){
							$response = array(
								'status' => 'SUCCESS',
								'message' => 'SUCCESSFULLY UPDATED DATA'
							);
						}else{
							$response = array(
								'status' => 'ERROR',
								'message' => 'ERROR INSERTING DATA'
							);
						}
					}else{
						$response = array(
							'status' => 'ERROR',
							'message' => 'ALL FIELDS ARE REQUIRED!'
						);
					}

				break;
				case 'fetchAll':
					$this->db->SELECT('*');
					$this->db->FROM("budget_year");
					$query = $this->db->GET();
					if($query->num_rows() > 0 ){
						$response = array(
							'status' => 'SUCCESS',
							'message' => 'SUCCESS FETCHING DATA',
							'payload' => $query->result()
						);
					}else{
						$response = array(
							'status' => 'ERROR',
							'message' => 'DATA NOT FOUND!'
						);
					}
				break;
				case 'fetchByID':
					$this->db->SELECT('*');
					$this->db->FROM('budget_year');
					$this->db->WHERE('budget_year_ID', $payload->budget_year_ID);
					$query = $this->db->GET();

					if($query->num_rows() > 0 ){
						$response = array(
							'status' => 'SUCCESS',
							'message' => 'SUCCESS FETCHING DATA',
							'payload' => $query->row()
						);
					}else{
						$response = array(
							'status' => 'ERROR',
							'message' => 'DATA NOT FOUND!'
						);
					}
				break;
				default:
					$response = array(
						'status' => 'ERROR',
						'message' => 'METHOD CANNOT BE EMPTY!'
					);
				break;
			}
		}else{
			$response = array(
				'status' => 'ERROR',
				'message' => 'PLEASE CHECK YOUR DATA!'
			);
		}
		return json_encode($response);
	}
	public function upsertAccount($payload){
		if($payload != null){
			switch ($payload->METHOD) {
				case 'insert':
					$data = array();
					$required_param = 1;

					if(isset($payload->account_TITLE) && !empty($payload->account_TITLE)){
						$data = array_merge($data, array('account_TITLE' => $payload->account_TITLE));
						$required_param--;
					}
					if($required_param == 0){
						$insert = $this->db->insert('accounts', $data);
						if($insert){
							$response = array(
								'status' => 'SUCCESS',
								'message' => 'SUCCESSFULLY SUBMITTED DATA'
							);
						}else{
							$response = array(
								'status' => 'ERROR',
								'message' => 'ERROR INSERTING DATA'
							);
						}
					}else{
						$response = array(
							'status' => 'ERROR',
							'message' => 'ALL FIELDS ARE REQUIRED!'
						);
					}

				break;

				case 'update':
					$required_param = 2;

					if(isset($payload->account_ID ) && !empty($payload->account_ID )){
						$this->db->where('account_ID ', $payload->account_ID );
						$required_param--;
					}
					if(isset($payload->account_TITLE) && !empty($payload->account_TITLE)){
						$this->db->set('account_TITLE', $payload->account_TITLE);
						$required_param--;
					}

					if($required_param == 0){
						$insert = $this->db->update('accounts');
						if($insert){
							$response = array(
								'status' => 'SUCCESS',
								'message' => 'SUCCESSFULLY UPDATED DATA'
							);
						}else{
							$response = array(
								'status' => 'ERROR',
								'message' => 'ERROR INSERTING DATA'
							);
						}
					}else{
						$response = array(
							'status' => 'ERROR',
							'message' => 'ALL FIELDS ARE REQUIRED!'
						);
					}

				break;
				case 'fetchAll':
					$this->db->SELECT('*');
					$this->db->FROM("accounts");
					$query = $this->db->GET();
					if($query->num_rows() > 0 ){
						$response = array(
							'status' => 'SUCCESS',
							'message' => 'SUCCESS FETCHING DATA',
							'payload' => $query->result()
						);
					}else{
						$response = array(
							'status' => 'ERROR',
							'message' => 'DATA NOT FOUND!'
						);
					}
				break;
				case 'fetchByID':
					$this->db->SELECT('*');
					$this->db->FROM('accounts');
					$this->db->WHERE('account_ID', $payload->account_ID);
					$query = $this->db->GET();
					if($query->num_rows() > 0 ){
						$response = array(
							'status' => 'SUCCESS',
							'message' => 'SUCCESS FETCHING DATA',
							'payload' => $query->row()
						);
					}else{
						$response = array(
							'status' => 'ERROR',
							'message' => 'DATA NOT FOUND!'
						);
					}
				break;
				default:
					$response = array(
						'status' => 'ERROR',
						'message' => 'METHOD CANNOT BE EMPTY!'
					);
				break;
			}
		}else{
			$response = array(
				'status' => 'ERROR',
				'message' => 'PLEASE CHECK YOUR DATA!'
			);
		}
		return json_encode($response);
	}
	public function upsertBudgetAllotted($payload){
		if($payload != null){
			switch ($payload->METHOD) {
				case 'insert':
					$data = array();
					$required_param = 4;

					if(isset($payload->budget_year_ID) && !empty($payload->budget_year_ID)){
						$data = array_merge($data, array('budget_year_ID' => $payload->budget_year_ID));
						$required_param--;
					}
					if(isset($payload->expense_ID) && !empty($payload->expense_ID)){
						$data = array_merge($data, array('expense_ID' => $payload->expense_ID));
						$required_param--;
					}
					if(isset($payload->account_ID) && !empty($payload->account_ID)){
						$data = array_merge($data, array('account_ID' => $payload->account_ID));
						$required_param--;
					}
					if(isset($payload->amount) && !empty($payload->amount)){
						$data = array_merge($data, array('amount' => $payload->amount));
						$required_param--;
					}
					if($required_param == 0){
						$insert = $this->db->insert('budget_allotted', $data);
						if($insert){
							$response = array(
								'status' => 'SUCCESS',
								'message' => 'SUCCESSFULLY SUBMITTED DATA'
							);
						}else{
							$response = array(
								'status' => 'ERROR',
								'message' => 'ERROR INSERTING DATA'
							);
						}
					}else{
						$response = array(
							'status' => 'ERROR',
							'message' => 'ALL FIELDS ARE REQUIRED!'
						);
					}

				break;

				case 'update':
					$required_param = 5;

					if(isset($payload->budget_allotted_id) && !empty($payload->budget_allotted_id)){
						$this->db->where('budget_allotted_id', $payload->budget_allotted_id);
						$required_param--;
					}
					if(isset($payload->budget_year_ID) && !empty($payload->budget_year_ID)){
						$this->db->set('budget_year_ID', $payload->budget_year_ID);
						$required_param--;
					}
					if(isset($payload->expense_ID) && !empty($payload->expense_ID)){
						$this->db->set('expense_ID', $payload->expense_ID);
						$required_param--;
					}
					if(isset($payload->account_ID) && !empty($payload->account_ID)){
						$this->db->set('account_ID', $payload->account_ID);
						$required_param--;
					}
					if(isset($payload->amount) && !empty($payload->amount)){
						$this->db->set('amount', $payload->amount);
						$required_param--;
					}

					if($required_param == 0){
						$insert = $this->db->update('budget_allotted');
						if($insert){
							$response = array(
								'status' => 'SUCCESS',
								'message' => 'SUCCESSFULLY UPDATED DATA'
							);
						}else{
							$response = array(
								'status' => 'ERROR',
								'message' => 'ERROR INSERTING DATA'
							);
						}
					}else{
						$response = array(
							'status' => 'ERROR',
							'message' => 'ALL FIELDS ARE REQUIRED!'
						);
					}

				break;
				case 'fetchAll':
					$this->db->SELECT('*');
					$this->db->FROM("budget_allotted ba");
					$this->db->join("budget_year by", "ba.budget_year_ID = by.budget_year_ID", "left");
					$this->db->join("expense_tbl et", "ba.expense_ID = et.expense_ID", "left");
					$this->db->join("accounts acc", "ba.account_ID = acc.account_ID", "left");
					$query = $this->db->GET();
					if($query->num_rows() > 0 ){
						$response = array(
							'status' => 'SUCCESS',
							'message' => 'SUCCESS FETCHING DATA',
							'payload' => $query->result()
						);
					}else{
						$response = array(
							'status' => 'ERROR',
							'message' => 'DATA NOT FOUND!'
						);
					}
				break;

				case 'fetchAllbyAccounts':
					$this->db->SELECT('*');
					$this->db->FROM("budget_allotted ba");
					$this->db->join("budget_year by", "ba.budget_year_ID = by.budget_year_ID", "left");
					$this->db->join("expense_tbl et", "ba.expense_ID = et.expense_ID", "left");
					$this->db->join("accounts acc", "ba.account_ID = acc.account_ID", "left");
					$this->db->where("ba.account_ID",$payload->account_ID);
					$this->db->order_by("et.expense_ID","ASC");
					$query = $this->db->GET();
					if($query->num_rows() > 0 ){
						$response = array(
							'status' => 'SUCCESS',
							'message' => 'SUCCESS FETCHING DATA',
							'payload' => $query->result()
						);
					}else{
						$response = array(
							'status' => 'ERROR',
							'message' => 'DATA NOT FOUND!'
						);
					}
				break;

				case 'fetchByID':
					$this->db->SELECT('*');
					$this->db->FROM('budget_allotted');
					$this->db->WHERE('budget_allotted_id', $payload->budget_allotted_id);
					$query = $this->db->GET();
					
					if($query->num_rows() > 0 ){
						$response = array(
							'status' => 'SUCCESS',
							'message' => 'SUCCESS FETCHING DATA',
							'payload' => $query->row()
						);
					}else{
						$response = array(
							'status' => 'ERROR',
							'message' => 'DATA NOT FOUND!'
						);
					}
				break;
				default:
					$response = array(
						'status' => 'ERROR',
						'message' => 'METHOD CANNOT BE EMPTY!'
					);
				break;
			}
		}else{
			$response = array(
				'status' => 'ERROR',
				'message' => 'PLEASE CHECK YOUR DATA!'
			);
		}
		return json_encode($response);
	}
	public function upsertExpenseEntry($payload){
		if($payload != null){
			switch ($payload->METHOD) {
				case 'insert':
					$data = array();
					$required_param = 5;

					if(isset($payload->expense_ID) && !empty($payload->expense_ID)){
						$data = array_merge($data, array('expense_ID' => $payload->expense_ID));
						$required_param--;
					}
					if(isset($payload->accounts) && !empty($payload->accounts)){
						$data = array_merge($data, array('accounts' => $payload->accounts));
						$required_param--;
					}
					if(isset($payload->created_by) && !empty($payload->created_by)){
						$data = array_merge($data, array('created_by' => $payload->created_by));
						$required_param--;
					}

					if(isset($payload->created_date) && !empty($payload->created_date)){
						$data = array_merge($data, array('created_date' => $payload->created_date));
						
					}


					if(isset($payload->or_no) && !empty($payload->or_no)){
						$data = array_merge($data, array('or_no' => $payload->or_no));
						$required_param--;
					}
					if(isset($payload->exp_amount) && !empty($payload->exp_amount)){
						$data = array_merge($data, array('exp_amount' => $payload->exp_amount));
						$required_param--;
					}
					if($required_param == 0){
						$insert = $this->db->insert('expense_entry', $data);
						if($insert){
							$response = array(
								'status' => 'SUCCESS',
								'message' => 'SUCCESSFULLY SUBMITTED DATA'
							);
						}else{
							$response = array(
								'status' => 'ERROR',
								'message' => 'ERROR INSERTING DATA'
							);
						}
					}else{
						$response = array(
							'status' => 'ERROR',
							'message' => 'ALL FIELDS ARE REQUIRED!'
						);
					}

				break;

				case 'update':
					$required_param = 6;

					if(isset($payload->expense_entry_ID) && !empty($payload->expense_entry_ID)){
						$this->db->where('expense_entry_ID', $payload->expense_entry_ID);
						$required_param--;
					}
					if(isset($payload->expense_ID) && !empty($payload->expense_ID)){
						$this->db->set('expense_ID', $payload->expense_ID);
						$required_param--;
					}
					if(isset($payload->accounts) && !empty($payload->accounts)){
						$this->db->set('accounts', $payload->accounts);
						$required_param--;
					}
					if(isset($payload->created_by) && !empty($payload->created_by)){
						$this->db->set('created_by', $payload->created_by);
						$required_param--;
					}
					if(isset($payload->or_no) && !empty($payload->or_no)){
						$this->db->set('or_no', $payload->or_no);
						$required_param--;
					}
					if(isset($payload->exp_amount) && !empty($payload->exp_amount)){
						$this->db->set('exp_amount', $payload->exp_amount);
						$required_param--;
					}
					if(isset($payload->created_date) && !empty($payload->created_date)){
						$this->db->set('created_date', $payload->created_date);
						
					}


					if($required_param == 0){
						$insert = $this->db->update('expense_entry');
						if($insert){
							$response = array(
								'status' => 'SUCCESS',
								'message' => 'SUCCESSFULLY UPDATED DATA'
							);
						}else{
							$response = array(
								'status' => 'ERROR',
								'message' => 'ERROR INSERTING DATA'
							);
						}
					}else{
						$response = array(
							'status' => 'ERROR',
							'message' => 'ALL FIELDS ARE REQUIRED!'
						);
					}

				break;
				case 'fetchAll':
					$this->db->SELECT('*');
					$this->db->FROM("expense_entry ee");
					$this->db->join("expense_tbl et", "ee.expense_ID = et.expense_ID", "left");
					$this->db->join("accounts acc", "ee.accounts = acc.account_ID", "left");
					$query = $this->db->GET();
					if($query->num_rows() > 0 ){

						$response = array(
							'status' => 'SUCCESS',
							'message' => 'SUCCESS FETCHING DATA',
							'payload' => $query->result()
						);
					}else{
						$response = array(
							'status' => 'ERROR',
							'message' => 'DATA NOT FOUND!'
						);
					}
				break;
				case 'fetchByID':
					$this->db->SELECT('*');
					$this->db->FROM('expense_entry');
					$this->db->WHERE('expense_entry_ID', $payload->expense_entry_ID);
					$query = $this->db->GET();
					
					if($query->num_rows() > 0 ){
						$response = array(
							'status' => 'SUCCESS',
							'message' => 'SUCCESS FETCHING DATA',
							'payload' => $query->row()
						);
					}else{
						$response = array(
							'status' => 'ERROR',
							'message' => 'DATA NOT FOUND!'
						);
					}
				break;
				default:
					$response = array(
						'status' => 'ERROR',
						'message' => 'METHOD CANNOT BE EMPTY!'
					);
				break;
			}
		}else{
			$response = array(
				'status' => 'ERROR',
				'message' => 'PLEASE CHECK YOUR DATA!'
			);
		}
		return json_encode($response);
	}
	public function upsertExpenseTable($payload){
		if($payload != null){
			switch ($payload->METHOD) {
				case 'insert':
					$data = array();
					$required_param = 3;

					if(isset($payload->expense_CODE) && !empty($payload->expense_CODE)){
						$data = array_merge($data, array('expense_CODE' => $payload->expense_CODE));
						$required_param--;
					}
					if(isset($payload->expense_TITLE) && !empty($payload->expense_TITLE)){
						$data = array_merge($data, array('expense_TITLE' => $payload->expense_TITLE));
						$required_param--;
					}
					if(isset($payload->expense_PARENT) && !empty($payload->expense_PARENT)){
						$data = array_merge($data, array('expense_PARENT' => $payload->expense_PARENT));
					}
					if(isset($payload->expense_STATUS) && !empty($payload->expense_STATUS)){
						$data = array_merge($data, array('expense_STATUS' => $payload->expense_STATUS));
						$required_param--;
					}
					if($required_param == 0){
						$insert = $this->db->insert('expense_tbl', $data);
						if($insert){
							$response = array(
								'status' => 'SUCCESS',
								'message' => 'SUCCESSFULLY SUBMITTED DATA'
							);
						}else{
							$response = array(
								'status' => 'ERROR',
								'message' => 'ERROR INSERTING DATA'
							);
						}
					}else{
						$response = array(
							'status' => 'ERROR',
							'message' => 'ALL FIELDS ARE REQUIRED!'
						);
					}

				break;

				case 'update':
					$required_param = 4;

					if(isset($payload->expense_ID) && !empty($payload->expense_ID)){
						$this->db->where('expense_ID', $payload->expense_ID);
						$required_param--;
					}
					if(isset($payload->expense_CODE) && !empty($payload->expense_CODE)){
						$this->db->set('expense_CODE', $payload->expense_CODE);
						$required_param--;
					}
					if(isset($payload->expense_TITLE) && !empty($payload->expense_TITLE)){
						$this->db->set('expense_TITLE', $payload->expense_TITLE);
						$required_param--;
					}
					$this->db->set('expense_PARENT', $payload->expense_PARENT);
					if(isset($payload->expense_STATUS) && !empty($payload->expense_STATUS)){
						$this->db->set('expense_STATUS', $payload->expense_STATUS);
						$required_param--;
					}

					if($required_param == 0){
						$insert = $this->db->update('expense_tbl');
						if($insert){
							$response = array(
								'status' => 'SUCCESS',
								'message' => 'SUCCESSFULLY UPDATED DATA'
							);
						}else{
							$response = array(
								'status' => 'ERROR',
								'message' => 'ERROR INSERTING DATA'
							);
						}
					}else{
						$response = array(
							'status' => 'ERROR',
							'message' => 'ALL FIELDS ARE REQUIRED!'
						);
					}

				break;
				case 'fetchAll':
					$this->db->SELECT('et.*, concat(et2.expense_CODE, " (" ,et2.expense_TITLE, ")") as Parent2');
					$this->db->FROM("expense_tbl et");
					$this->db->join("expense_tbl et2"," et.expense_PARENT = et2.expense_ID", "left");
					$query = $this->db->GET();
					if($query->num_rows() > 0 ){
						$response = array(
							'status' => 'SUCCESS',
							'message' => 'SUCCESS FETCHING DATA',
							'payload' => $query->result()
						);
					}else{
						$response = array(
							'status' => 'ERROR',
							'message' => 'DATA NOT FOUND!'
						);
					}
				break;
				case 'fetchByID':
					$this->db->SELECT('*');
					$this->db->FROM('expense_tbl');
					$this->db->WHERE('expense_ID', $payload->expense_ID);
					$query = $this->db->GET();
					
					if($query->num_rows() > 0 ){
						$response = array(
							'status' => 'SUCCESS',
							'message' => 'SUCCESS FETCHING DATA',
							'payload' => $query->row()
						);
					}else{
						$response = array(
							'status' => 'ERROR',
							'message' => 'DATA NOT FOUND!'
						);
					}
				break;
				default:
					$response = array(
						'status' => 'ERROR',
						'message' => 'METHOD CANNOT BE EMPTY!'
					);
				break;
			}
		}else{
			$response = array(
				'status' => 'ERROR',
				'message' => 'PLEASE CHECK YOUR DATA!'
			);
		}
		return json_encode($response);
	}
	public function fetchReport($payload){
		if($payload != null){
			switch ($payload->METHOD) {
				case 'fetch_yearly':
					$this->db->SELECT('*');
					$this->db->FROM("budget_allotted ba");
					$this->db->join("budget_year by", "ba.budget_year_ID = by.budget_year_ID", "left");
					$this->db->join("expense_tbl et", "ba.expense_ID = et.expense_ID", "left");
					$this->db->join("accounts acc", "ba.account_ID = acc.account_ID", "left");
					$this->db->like('ba.created_date', $payload->created_date);
					$this->db->like('ba.account_ID', $payload->account_ID);
					$query = $this->db->GET();
					if($query->num_rows() > 0 ){
						$response = array(
							'status' => 'SUCCESS',
							'message' => 'SUCCESS FETCHING DATA',
							'payload' => $query->result()
						);
					}else{
						$response = array(
							'status' => 'ERROR',
							'message' => 'DATA NOT FOUND!'
						);
					}
				break;
				case 'fetch_monthly_breakdown':
					/*$this->db->SELECT('*');
					$this->db->FROM("budget_allotted ba");
					$this->db->join("budget_year by", "ba.budget_year_ID = by.budget_year_ID", "left");
					$this->db->join("expense_tbl et", "ba.expense_ID = et.expense_ID", "left");
					$this->db->join("accounts acc", "ba.account_ID = acc.account_ID", "left");
					$this->db->join("expense_entry ee", "ee.expense_ID = ba.expense_ID", "left");
					$this->db->like('ba.created_date', $payload->created_date);
					$this->db->like('ba.account_ID', $payload->account_ID);
					$query = $this->db->GET();*/
					$sql = "SELECT * FROM expense_entry where created_date LIKE '%".$payload->created_date."%' and accounts = '".$payload->account_ID."'";
					$query = $this->db->query($sql);
					if($query->num_rows() > 0 ){
						$response = array(
							'status' => 'SUCCESS',
							'message' => 'SUCCESS FETCHING DATA',
							'payload' => $query->result()
						);
					}else{
						$response = array(
							'status' => 'ERROR',
							'message' => 'DATA NOT FOUND!'
						);
					}
					break;
				case 'fetch_monthly_summary':
				//@TOD
					$sql = "SELECT expense_ID, SUM(exp_amount) as exp_amount FROM expense_entry where created_date LIKE '%".$payload->created_date."%' and accounts = '".$payload->account_ID."' GROUP BY expense_ID ";
					#echo $q;
					$query = $this->db->query($sql);
					
					
					if($query->num_rows() > 0 ){
						$response = array(
							'status' => 'SUCCESS',
							'message' => 'SUCCESS FETCHING DATA',
							'payload' => $query->result()
						);
					}else{
						$response = array(
							'status' => 'ERROR',
							'message' => 'DATA NOT FOUND!'
						);
					}
				break;

				case 'fetch_prev_summary':
				//@TOD
					$sql = "SELECT expense_ID, SUM(exp_amount) as exp_amount FROM expense_entry where created_date <= '".$payload->created_date."-31' and accounts = '".$payload->account_ID."' GROUP BY expense_ID ";
					#echo $q;
					$query = $this->db->query($sql);
					
					
					if($query->num_rows() > 0 ){
						$response = array(
							'status' => 'SUCCESS',
							'message' => 'SUCCESS FETCHING DATA',
							'payload' => $query->result()
						);
					}else{
						$response = array(
							'status' => 'ERROR',
							'message' => 'DATA NOT FOUND!'
						);
					}
				break;


				default:
					$response = array(
						'status' => 'ERROR',
						'message' => 'METHOD CANNOT BE EMPTY!'
					);
				break;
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
