<?php

namespace App\Models;

use CodeIgniter\Model;

class ShipmentModel extends Model
{
    protected $table         = 'shipments';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;

    protected $allowedFields = ['order_id', 'courier', 'tracking_number', 'shipped_at'];

    public function forOrder(int $orderId): ?array
    {
        return $this->where('order_id', $orderId)->first();
    }

    
    public function queue(): array
    {
        return $this->db->table('orders o')
            ->select('o.*, users.name AS customer_name, users.email')
            ->join('users', 'users.id = o.user_id')
            ->where('o.status', 'processing')
            ->orderBy('o.created_at', 'ASC')
            ->get()->getResultArray();
    }

    
    public function inTransit(): array
    {
        return $this->select('shipments.*, orders.code, orders.status, users.name AS customer_name')
            ->join('orders', 'orders.id = shipments.order_id')
            ->join('users', 'users.id = orders.user_id')
            ->where('orders.status', 'shipped')
            ->orderBy('shipments.shipped_at', 'DESC')
            ->findAll();
    }
}
