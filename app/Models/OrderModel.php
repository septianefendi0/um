<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table = 'orders';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'user_id', 'order_code', 'status', 'total', 'shipping_cost',
        'grand_total', 'courier', 'service', 'tracking_no', 'payment_status',
        'created_at', 'updated_at'
    ];
    protected $useTimestamps = true;

    public function getOrdersWithUser()
    {
        return $this->select('orders.*, users.name as user_name, users.email')
                    ->join('users', 'users.id = orders.user_id')
                    ->orderBy('orders.created_at', 'DESC')
                    ->findAll();
    }
}
