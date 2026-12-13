<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrderModel;
use App\Models\ProductModel;
use App\Models\UserModel;

class Dashboard extends BaseController
{
    public function index(): string
    {
        $orders = new OrderModel();

        $statusCounts = [];
        foreach ($orders->statusDistribution() as $row) {
            $statusCounts[$row['status']] = (int) $row['total'];
        }

        $revenue = 0;
        foreach ($orders->revenueLastDays(14) as $row) {
            $revenue += (int) $row['revenue'];
        }

        return view('admin/dashboard', [
            'statusCounts' => $statusCounts,
            'revenue14'    => $revenue,
            'totalOrders'  => array_sum($statusCounts),
            'customers'    => (new UserModel())->where('role', 'customer')->countAllResults(),
            'products'     => (new ProductModel())->where('status', 'aktif')->countAllResults(),
            'recentOrders' => $orders->orderBy('created_at', 'DESC')->limit(5)->find(),
            'bestSellers'  => (new ProductModel())->bestSellers(5),
        ]);
    }
}
