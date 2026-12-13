<?php

namespace App\Models;

use CodeIgniter\Model;

class PaymentModel extends Model
{
    protected $table         = 'payments';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $updatedField  = '';

    protected $allowedFields = ['order_id', 'user_id', 'amount', 'proof', 'status', 'note', 'verified_by', 'verified_at'];

    public function latestForOrder(int $orderId): ?array
    {
        return $this->where('order_id', $orderId)->orderBy('id', 'DESC')->first();
    }

    
    public function pendingVerification(): array
    {
        return $this->select('payments.*, orders.code, users.name AS customer_name')
            ->join('orders', 'orders.id = payments.order_id')
            ->join('users', 'users.id = payments.user_id')
            ->where('payments.status', 'waiting_verification')
            ->orderBy('payments.created_at', 'ASC')
            ->findAll();
    }

    public function findByOrderAndUser(int $orderId, int $userId): ?array
    {
        return $this->where(['order_id' => $orderId, 'user_id' => $userId])->orderBy('id', 'DESC')->first();
    }
}
