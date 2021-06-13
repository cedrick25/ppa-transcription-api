<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use chriskacerguis\RestServer\RestController;

class Notifications extends RestController {

    public function open_get() {
        $notification_id  = $this->get('notification_id');

        if (isset($notification_id)) {
            $token  = $this->authorization_token->validateToken();
            $userId = $token['data']->user_account_id;
    
            $open = $this->Notifications_model->update(['opened_at' => date('Y-m-d H:i:sa')], $notification_id);

            $userlogsData = [
                'user_account_id'      => $userId,
                'user_log_description' => 'User opened notification.',
                'old_values'           => $notification_id,
                'created_at'           => date('Y-m-d H:i:sa'),
            ];
            $userLogs = $this->User_logs_model->create($userlogsData);
    
            $this->response([
                'status'  => 'Success',
                'message' => 'Viewed notification.',
            ], 200);
        }

        $this->response([
            'status' => 'Error'
        ], 400);
	}

    public function unread_get() {
        $token  = $this->authorization_token->validateToken();
		$userId = $token['data']->user_account_id;

        $where = [
            'notifications.recipient_id' => $userId,
            'notifications.opened_at'    => null,
        ];
		$notifications = $this->Notifications_model->list_all($where, null, null, null, null, ['return_count' => true]);

        $this->response([
            'status'  => 'Success',
            'message' => 'Success fetching notifications!',
            'payload' => [
                'count' => $notifications
            ],
        ], 200);
	}

    public function get_get() {
        $token  = $this->authorization_token->validateToken();
		$userId = $token['data']->user_account_id;

        $limit  = $this->get('limit')  ?? null;
        $offset = $this->get('offset') ?? null;
        $like   = $this->get('like')   ?? null;

        $where = [
            'notifications.recipient_id' => $userId
        ];

		$join = [
			['user_details as sender', 'notifications.sender_id = sender.user_account_id', 'LEFT'],
			['meetings',               'notifications.meeting_id = meetings.meeting_id',   'LEFT'],
		];
        
        $params = [
            'like'     => [
                ['notifications.notification_title',       $like],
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
                meetings.meeting_id,
                sender.first_name,
                sender.last_name,
                notifications.created_at,
                notifications.opened_at,
                (
                    CASE
                        WHEN notifications.opened_at IS NULL THEN "N"
                        ELSE "Y"
                    END
                ) as is_read,
            '
        ];

		$notifications  = $this->Notifications_model->list_all($where, $limit, $offset, 'is_read, notifications.created_at DESC', $join, $params);
		$total          = $this->Notifications_model->list_all($where, null, null, null, $join, array_merge($params, ['return_count' => true]));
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