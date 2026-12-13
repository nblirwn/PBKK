<?php

namespace App\Controllers;

use App\Libraries\OrderService;
use App\Models\OrderItemModel;
use App\Models\OrderModel;
use App\Models\OrderStatusLogModel;
use App\Models\PaymentModel;
use App\Models\ShipmentModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Order extends BaseController
{
    public function index(): string
    {
        return view('frontend/order/index', [
            'orders' => (new OrderModel())->forUser(session('user_id')),
        ]);
    }

    public function show(int $id): string
    {
        $order = $this->findOwned($id);

        return view('frontend/order/show', [
            'order'    => $order,
            'items'    => (new OrderItemModel())->forOrder($id),
            'payment'  => (new PaymentModel())->latestForOrder($id),
            'shipment' => (new ShipmentModel())->forOrder($id),
            'logs'     => (new OrderStatusLogModel())->forOrder($id),
        ]);
    }

    public function cancel(int $id)
    {
        $order = $this->findOwned($id);

        if ($order['status'] !== 'pending_payment') {
            return redirect()->back()->with('error', 'Hanya pesanan yang belum dibayar yang bisa dibatalkan.');
        }

        try {
            (new OrderService())->cancelOrder($id, (int) session('user_id'), 'Dibatalkan oleh pembeli.');
        } catch (\App\Libraries\OrderException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        return redirect()->to(url_to('order.show', $id))->with('success', 'Pesanan dibatalkan dan stok dikembalikan.');
    }

    public function confirm(int $id)
    {
        $order = $this->findOwned($id);

        if ($order['status'] !== 'shipped') {
            return redirect()->back()->with('error', 'Pesanan belum dikirim.');
        }

        try {
            (new OrderService())->completeOrder($id, (int) session('user_id'));
        } catch (\App\Libraries\OrderException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        return redirect()->to(url_to('order.show', $id))->with('success', 'Terima kasih! Pesanan selesai.');
    }

    private function findOwned(int $id): array
    {
        $order = (new OrderModel())->find($id);

        
        if ($order === null || (int) $order['user_id'] !== (int) session('user_id')) {
            throw PageNotFoundException::forPageNotFound('Pesanan tidak ditemukan.');
        }

        return $order;
    }
}
