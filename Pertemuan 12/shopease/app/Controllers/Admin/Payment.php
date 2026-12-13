<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\OrderService;
use App\Models\PaymentModel;

class Payment extends BaseController
{
    public function index(): string
    {
        $payments = new PaymentModel();

        return view('admin/payments/index', [
            'pending' => $payments->pendingVerification(),
            'history' => $payments->select('payments.*, orders.code, users.name AS customer_name')
                ->join('orders', 'orders.id = payments.order_id')
                ->join('users', 'users.id = payments.user_id')
                ->whereIn('payments.status', ['verified', 'rejected'])
                ->orderBy('payments.verified_at', 'DESC')
                ->limit(20)
                ->find(),
        ]);
    }

    public function approve(int $id)
    {
        try {
            (new OrderService())->approvePayment($id, (int) session('user_id'));
        } catch (\App\Libraries\OrderException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        return redirect()->back()->with('success', 'Pembayaran disetujui. Pesanan diproses.');
    }

    public function reject(int $id)
    {
        $note = trim((string) $this->request->getPost('note'));

        if ($note === '') {
            return redirect()->back()->with('error', 'Tuliskan alasan penolakan.');
        }

        try {
            (new OrderService())->rejectPayment($id, (int) session('user_id'), $note);
        } catch (\App\Libraries\OrderException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        return redirect()->back()->with('success', 'Pembayaran ditolak. Pesanan kembali menunggu pembayaran.');
    }
}
