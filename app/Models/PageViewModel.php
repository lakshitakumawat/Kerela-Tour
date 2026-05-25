<?php

namespace App\Models;

use CodeIgniter\Model;

class PageViewModel extends Model
{
    protected $table         = 'analytics_page_views';
    protected $primaryKey    = 'id';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'session_id', 'visitor_id', 'user_id', 'page_url', 'page_title',
        'time_on_page', 'is_entry', 'is_exit', 'created_at',
    ];
}
