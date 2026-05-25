<?php

namespace App\Models;

use CodeIgniter\Model;

class AnalyticsSessionModel extends Model
{
    protected $table         = 'analytics_sessions';
    protected $primaryKey    = 'id';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'session_id', 'visitor_id', 'user_id', 'start_time', 'end_time',
        'duration', 'is_bounce', 'entry_page', 'exit_page', 'page_count',
        'traffic_source', 'referrer_url', 'utm_source', 'utm_medium',
        'utm_campaign', 'utm_term', 'utm_content', 'created_at',
    ];
}
