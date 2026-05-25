<?php

namespace App\Models;

use CodeIgniter\Model;

class VisitorModel extends Model
{
    protected $table         = 'analytics_visitors';
    protected $primaryKey    = 'id';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'visitor_id', 'ip_address', 'country', 'region', 'city',
        'device_type', 'browser', 'os', 'user_agent', 'language',
        'first_visit', 'last_visit', 'total_visits',
    ];
}
