<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\OrderService;
use App\Models\OrderItemModel;
use App\Models\OrderModel;
use App\Models\OrderStatusLogModel;
use App\Models\PaymentModel;
use App\Models\ShipmentModel;

class Order extends BaseController
{
    public function index(): string
    {
        $orders = new OrderModel();

        return view('admin/orders/index', [
            'orders' => $orders->search([
                'status' => $this->request->getGet('status'),
                'q'      => $this->request->getGet('q'),
            ]),
            'pager'  => $orders->pager,
        ]);
    }

    public function show(int $id): string
    {
        $order = (new OrderModel())->find($id);

        if ($order === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Pesanan tidak ditemukan.');
        }

        return view('admin/orders/show', [
            'order'    => $order,
            'items'    => (new OrderItemModel())->forOrder($id),
            'payment'  => (new PaymentModel())->latestForOrder($id),
            'shipment' => (new ShipmentModel())->forOrder($id),
            'logs'     => (new OrderStatusLogModel())->forOrder($id),
        ]);
    }

    public function cancel(int $id)
    {
        try {
            (new OrderService())->cancelOrder($id, (int) session('user_id'), 'Dibatalkan oleh admin.');
        } catch (\App\Libraries\OrderException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        return redirect()->back()->with('success', 'Pesanan dibatalkan dan stok dikembalikan.');
    }
}
