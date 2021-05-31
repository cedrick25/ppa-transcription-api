<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use chriskacerguis\RestServer\RestController;

class User_logs extends RestController {
    public function fetchAllUserLogs_get(){
        $limit      = $this->get('limit')  ?? null;
        $offset     = $this->get('offset') ?? null;
        $like       = $this->get('like')   ?? null;
        $ul_ua_id   = $this->get('id')     ?? null;

        if ($ul_ua_id == null) {
            $where = null;
        } else {
            $where = [
                'UL_UA_ID' => $ul_ua_id,
            ];
        }
        
		$join = [
			['user_account_details', 'user_logs.UL_UA_ID = user_account_details.UA_ID', 'LEFT']
		];
        
        $params = [
            'like'     => [
                ['user_logs.UL_DESCRIPTION', $like],
                ['user_account_details.UAD_FNAME', $like, null, 'or'],
                ['user_account_details.UAD_LNAME', $like, null, 'or'],
            ],
            'group_by' => 'user_logs.UL_ID',
        ];

		$user_logs   = $this->User_logs_model->list_all($where, $limit, $offset, 'user_logs.UL_CREATED_AT DESC', $join, $params);
		$total       = $this->User_logs_model->list_all(null, null, null, null, $join, array_merge($params, ['return_count' => true]));
        $totalPages  = $limit ? ceil($total / $limit) : 1;

        if ($user_logs) {
			$this->response([
				'status'     => 'SUCCESS',
				'message'    => 'SUCCESS FETCHING USER LOGS!',
				'payload'    => $user_logs,
                'total'      => $total,
                'totalPages' => $totalPages,
                'limit'      => $limit,
                'offset'     => $offset,
                'like'       => $like,
			], 200);
		} else {
			$this->response([
				'status'  => 'ERROR',
				'message' => 'ERROR FETCHING',
			], 400);
		}
	}

}