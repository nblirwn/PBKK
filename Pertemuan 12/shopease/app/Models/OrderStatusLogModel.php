<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderStatusLogModel extends Model
{
    protected $table         = 'order_status_logs';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $updatedField  = '';

    protected $allowedFields = ['order_id', 'status', 'note', 'user_id'];

    public function forOrder(int $orderId): array
    {
        return $this->select('order_status_logs.*, users.name AS user_name')
            ->join('users', 'users.id = order_status_logs.user_id', 'left')
            ->where('order_id', $orderId)
            ->orderBy('order_status_logs.id')
            ->findAll();
    }
}
