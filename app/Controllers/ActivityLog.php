<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ActivityLogModel;
use App\Models\UserModel;

class ActivityLog extends BaseController
{
    public function index()
    {
        $logModel  = new ActivityLogModel();
        $userModel = new UserModel();

        $logs = $logModel->orderBy('created_at', 'DESC')
                         ->limit(100)
                         ->findAll();

        // mapping id_user -> username
        $userIds = array_filter(array_unique(array_column($logs, 'id_user')));
        $userMap = [];

        if (!empty($userIds)) {
            $users = $userModel->whereIn('id_user', $userIds)->findAll();
            foreach ($users as $u) {
                $userMap[$u['id_user']] = $u['username'];
            }
        }

        $data = [
            'title'   => 'Log Aktivitas',
            'logs'    => $logs,
            'userMap' => $userMap,
        ];

        return view('activity_log/index', $data);
    }
}
