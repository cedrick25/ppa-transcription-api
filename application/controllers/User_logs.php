<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use chriskacerguis\RestServer\RestController;

class User_logs extends RestController {

    public function get_get()
    {
        $limit      = $this->get('limit')   ?? null;
        $offset     = $this->get('offset')  ?? null;
        $like       = $this->get('like')    ?? null;
        $user_id    = $this->get('user_id') ?? null;
        $date_start = $this->get('start')   ?? null;
        $date_end   = $this->get('end')     ?? null;

        $where = [];

        if ($user_id)    $where['user_logs.user_account_id'] = $user_id;
        if ($date_start) $where['user_logs.created_at >=']   = date('Y-m-d', strtotime($date_start));
        if ($date_end)   $where['user_logs.created_at <=']   = date('Y-m-d', strtotime($date_end));

		$join = [
			['user_details', 'user_logs.user_account_id = user_details.user_account_id', 'LEFT']
		];
        
        $params = [
            'like'     => [
                ['user_logs.user_log_description', $like],
                ['user_details.first_name',        $like, null, 'or'],
                ['user_details.last_name',         $like, null, 'or'],
            ],
            'group_by' => 'user_logs.user_log_id',
            'select'   => '
                user_logs.user_account_id,
                user_logs.user_log_id,
                user_logs.user_log_description,
                user_details.first_name,
                user_details.last_name,
                user_logs.created_at,
            '
        ];

		$user_logs  = $this->User_logs_model->list_all($where, $limit, $offset, 'user_logs.created_at DESC', $join, $params);
		$total      = $this->User_logs_model->list_all(null, null, null, null, $join, array_merge($params, ['return_count' => true]));
        $totalPages = $limit ? ceil($total / $limit) : 1;

        if ($user_logs) {
			$this->response([
				'status'     => 'Success',
				'message'    => 'Success fetching user logs!',
				'payload'    => $user_logs,
                'total'      => $total,
                'totalPages' => $totalPages,
                'limit'      => $limit,
                'offset'     => $offset,
                'like'       => $like,
			], 200);
		} else {
			$this->response([
				'status'  => 'Error',
				'message' => 'Error fetching',
			], 400);
		}
	}

}