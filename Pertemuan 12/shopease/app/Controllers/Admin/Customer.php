<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrderModel;
use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Customer extends BaseController
{
    public function index(): string
    {
        $users = new UserModel();

        return view('admin/customers/index', [
            'customers' => $users->select('users.*, COUNT(orders.id) AS order_count, COALESCE(SUM(CASE WHEN orders.status != "cancelled" THEN orders.total ELSE 0 END), 0) AS total_spent')
                ->join('orders', 'orders.user_id = users.id', 'left')
                ->where('users.role', 'customer')
                ->groupBy('users.id')
                ->orderBy('users.name')
                ->findAll(),
        ]);
    }

    public function show(int $id): string
    {
        $users = new UserModel();
        $user  = $users->find($id);

        if ($user === null || $user['role'] !== 'customer') {
            throw PageNotFoundException::forPageNotFound('Pelanggan tidak ditemukan.');
        }

        return view('admin/customers/show', [
            'customer' => $user,
            'addresses'=> (new \App\Models\AddressModel())->forUser($id),
            'orders'   => (new OrderModel())->forUser($id),
        ]);
    }
}
