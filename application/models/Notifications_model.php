<?php
defined('BASEPATH') OR exit('No direct script access allowed');
header("Access-Control-Allow-Origin: *");
class Notifications_model extends MY_Model {

    public function __construct()
    {
        parent::__construct();
        $this->primary_key = 'notification_id';
        $this->tbl         = 'notifications';
        
    }
}
