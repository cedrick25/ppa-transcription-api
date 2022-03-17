<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use chriskacerguis\RestServer\RestController;

class Email extends RestController {

    function __construct() {
        parent::__construct();
        $this->load->library('session');
        $this->load->library('curl');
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
            $date = new DateTime();
            $dt = date_format($date,"Y-m-d H:i:s");
            
		    $user = $this->User_accounts_model->get($where, null, $join);
            $firstname  =   $user['first_name'];
            $lastname   =   $user['last_name'];
            $fullname   =   $firstname .' '. $lastname;

            $message_CONTENT = $payload->message_CONTENT;
            $message         = 'Hi ' .$fullname. ', ' .$message_CONTENT;   

            /* Endpoint */
            $url = 'http://192.168.1.200/ppa-api-uams/wsv1/api/insertSMSManually';

            /* eCurl */
            $curl = curl_init($url);
    
            /* Data */
            $data = array(
                'message_CONTENT'   => $message,
                'message_DATETIME'  => $dt,
                'message_TO' 	    => $user['contact_number'],
                'api_key'           => '39771245920210915063156',
                "CREATED_BY"        => $user['user_account_id'],
            );
            // echo json_encode($data);
            /* Set JSON data to POST */
            curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($data));

            /* Define content type */
            curl_setopt($curl, CURLOPT_HTTPHEADER, array('Content-Type:application/json'));

            /* Return json */
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

            /* make request */
            $result = curl_exec($curl);
            echo $result;
                
            /* close curl */
            curl_close($curl);

            // new curl

            /* Endpoint */
            // $url2 = 'http://192.168.100.4/ppa-api-uams/wsv1/api/email';
            // $url2 = 'http://192.168.1.219/ppa-api-uams/wsv1/api/email';

            // /* eCurl */
            // $curl = curl_init($url2);
    
            // /* Data */
            // $data2 = array(
            //     'message_CONTENT'   => $message,
            //     'message_TO' 	    => $message_TO,
            // );
            // // echo json_encode($data);
            // /* Set JSON data to POST */
            // curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($data2));

            // /* Define content type */
            // curl_setopt($curl, CURLOPT_HTTPHEADER, array('Content-Type:application/json'));

            // /* Return json */
            // curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

            // /* make request */
            // $result = curl_exec($curl);
            // // echo $result;
                
            // /* close curl */
            // curl_close($curl);
 
            // $this->response([
            //     'status'  => 'Success',
            //     'message' => 'Success Sending OTP!',
            // ], 200);
            // return true;        
           

        } else {
            $this->response([
                'status'  => 'ERROR',
				'message' => 'Empty Payload.'
            ], 400);
		}
    }
}

