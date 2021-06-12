<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use chriskacerguis\RestServer\RestController;

class Notifications extends RestController {

    public function get_get() {
        $decodedToken    = $this->authorization_token->validateToken();
		$userIDFromToken = $decodedToken['data']->user_account_id;

        $limit  = $this->get('limit')  ?? null;
        $offset = $this->get('offset') ?? null;
        $like   = $this->get('like')   ?? null;

		$join = [
			['user_details as sender', 'notifications.sender_id = sender.user_account_id', 'LEFT'],
			['meetings',               'notifications.meeting_id = meetings.meeting_id',   'LEFT'],
		];
        
        $params = [
            'like'     => [
                ['notifications.notification_title',       $like],
                ['notifications.notification_description', $like, null, 'or'],
                ['sender.first_name',                      $like, null, 'or'],
                ['sender.last_name',                       $like, null, 'or'],
                ['meetings.meeting_name',                  $like, null, 'or'],
            ],
            'group_by' => 'notifications.notification_id',
            'select'   => '
                notifications.notification_id,
                notifications.notification_title,
                notifications.notification_description,
                meetings.meeting_name,
                sender.first_name,
                sender.last_name,
                notifications.opened_at,
                notifications.created_at,
            '
        ];

		$notifications  = $this->Notifications_model->list_all(null, $limit, $offset, 'notifications.created_at DESC', $join, $params);
		$total          = $this->Notifications_model->list_all(null, null, null, null, $join, array_merge($params, ['return_count' => true]));
        $totalPages     = $limit ? ceil($total / $limit) : 1;

        if ($notifications) {
			$this->response([
				'status'     => 'Success',
				'message'    => 'Success fetching notifications!',
				'payload'    => $notifications,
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