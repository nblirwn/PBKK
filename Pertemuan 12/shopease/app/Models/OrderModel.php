<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table         = 'orders';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $updatedField  = '';

    protected $allowedFields = ['user_id', 'code', 'status', 'subtotal', 'shipping_cost', 'total', 'shipping_address'];

    
    public const TRANSITIONS = [
        'pending_payment'      => ['waiting_verification', 'cancelled'],
        'waiting_verification' => ['processing', 'pending_payment', 'cancelled'],
        'processing'           => ['shipped', 'cancelled'],
        'shipped'              => ['completed'],
        'completed'            => [],
        'cancelled'            => [],
    ];

    public function canTransition(string $from, string $to): bool
    {
        return in_array($to, self::TRANSITIONS[$from] ?? [], true);
    }

    public function forUser(int $userId): array
    {
        return $this->where('user_id', $userId)->orderBy('created_at', 'DESC')->findAll();
    }

    public function search(array $filters = []): array
    {
        $builder = $this->select('orders.*, users.name AS customer_name')
            ->join('users', 'users.id = orders.user_id')
            ->orderBy('orders.created_at', 'DESC');

        if (! empty($filters['status'])) {
            $builder->where('orders.status', $filters['status']);
        }

        if (! empty($filters['q'])) {
            $builder->groupStart()
                ->like('orders.code', $filters['q'])
                ->orLike('users.name', $filters['q'])
                ->groupEnd();
        }

        return $builder->paginate(10, 'orders');
    }

    public function generateCode(): string
    {
        do {
            $code = 'SE-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
        } while ($this->where('code', $code)->first() !== null);

        return $code;
    }

    
    public function dailyReport(string $from, string $to, ?string $status = null): array
    {
        $builder = $this->select('DATE(created_at) AS date, COUNT(*) AS orders, SUM(total) AS revenue')
            ->where('created_at >=', $from . ' 00:00:00')
            ->where('created_at <=', $to . ' 23:59:59')
            ->whereNotIn('status', ['cancelled'])
            ->groupBy('date')
            ->orderBy('date', 'DESC');

        if ($status !== null && $status !== '') {
            $builder->where('status', $status);
        }

        return $builder->findAll();
    }

    public function statusDistribution(): array
    {
        return $this->select('status, COUNT(*) AS total')->groupBy('status')->findAll();
    }

    public function revenueLastDays(int $days = 14): array
    {
        return $this->select('DATE(created_at) AS date, SUM(total) AS revenue')
            ->where('created_at >=', date('Y-m-d 00:00:00', strtotime('-' . ($days - 1) . ' days')))
            ->whereNotIn('status', ['cancelled'])
            ->groupBy('date')
            ->orderBy('date')
            ->findAll();
    }
}
