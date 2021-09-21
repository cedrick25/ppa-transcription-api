<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use chriskacerguis\RestServer\RestController;

class Email extends RestController {

    function __construct() {
        parent::__construct();
        $this->load->library('session');
        // $this->load->helper('form');
    }

    public function Email_post() 
    {
		$payload = json_decode(file_get_contents('php://input'));

		if ($payload != null) {
            $data   = (array) $payload;

            $message_TO = $payload->message_TO;
            $join  = [
                ['user_details', 'user_accounts.user_account_id = user_details.user_account_id', 'LEFT'],
            ];

            $where = [
                'user_accounts.email_address' => $message_TO,
            ];
            
		    $user = $this->User_accounts_model->get($where, null, $join);
            $firstname  =   $user['first_name'];
            $lastname   =   $user['last_name'];
            $fullname   =   $firstname .' '. $lastname;
            
            $message_CONTENT = $payload->message_CONTENT;
            $message         = 'Hi ' .$fullname. ', ' .$message_CONTENT;    
            echo $message;  
            
            $email_config = Array(
                'protocol'  => 'smtp',
                'smtp_host' => '192.168.1.237',
                'smtp_port' => '25',
                'smtp_user' => 'notification@probation.gov.ph',
                'smtp_from_name' => 'PPA Notification',
                'smtp_pass' => 'n0ticePPA1',
                'mailtype'  => 'html',
                'charset' => 'utf-8',
                'starttls'  => true,
                'newline'   => "\r\n"
            );

            $this->load->library('email', $email_config);

            $this->email->from($email_config['smtp_user'], $email_config['smtp_from_name']);
            $this->email->to($message_TO);
            $this->email->cc('');
            $this->email->bcc('');
            $this->email->subject('OTP');

            $this->email->message($message);

            if($this->email->send()) {
                $this->response([
                    'status'  => 'Success',
                    'message' => 'Success Sending OTP!',
                ], 200);
                // return true;        
            } else {
                $this->response( [
                    'status'  => 'Error',
                    'message' => 'Error Sending OTP.'
                ], 404 );
                // return false;
            }
            // echo $this->email->print_debugger();

        } else {
            $this->response([
                'status'  => 'ERROR',
				'message' => 'Empty Payload.'
            ], 400);
		}
    }
}
