<?php

namespace App\Models;

use CodeIgniter\Model;

class BookingModel extends Model
{
    protected $table            = 'bookings';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['user_id', 'package_id', 'booking_date', 'persons', 'total_amount', 'special_req', 'status', 'payment_method'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [
        'user_id' => 'required|integer',
        'package_id' => 'required|integer',
        'booking_date' => 'required|valid_date[Y-m-d]',
        'status' => 'permit_empty|in_list[pending,confirmed,cancelled]',
        'payment_method' => 'permit_empty',
    ];
    protected $validationMessages   = [
        'booking_date' => [
            'valid_date' => 'Please provide a valid date.',
        ],
    ];
    protected $skipValidation       = true;
    protected $cleanValidationRules = true;

    // Custom validation for future date
    public function check_future_date($date)
    {
        return strtotime($date) >= strtotime(date('Y-m-d'));
    }

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];
}
