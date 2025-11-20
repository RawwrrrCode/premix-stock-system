<?php

namespace App\Models;

use CodeIgniter\Model;

class ActivityLogModel extends Model
{
    protected $table            = 'activity_log';
    protected $primaryKey       = 'id_log';
    protected $allowedFields    = [
        'id_user', 'aktivitas', 'deskripsi', 'ip_address', 'user_agent', 'created_at'
    ];
    protected $useAutoIncrement = true;

    // kita pakai created_at dari DB (DEFAULT CURRENT_TIMESTAMP)
    protected $useTimestamps = false;
}
