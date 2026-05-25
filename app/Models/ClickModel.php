<?php

namespace App\Models;

use CodeIgniter\Model;

class ClickModel extends Model
{
    protected $table         = 'analytics_clicks';
    protected $primaryKey    = 'id';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'session_id', 'page_url', 'x_percent', 'y_percent',
        'element_tag', 'element_text', 'created_at',
    ];
}
