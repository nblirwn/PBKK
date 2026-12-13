<?php

namespace App\Controllers;

use App\Libraries\FileUploader;
use App\Libraries\OrderService;
use App\Models\OrderModel;
use App\Models\PaymentModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Payment extends BaseController
{
    public function upload(int $orderId)
    {
        $order = (new OrderModel())->find($orderId);

        if ($order === null || (int) $order['user_id'] !== (int) session('user_id')) {
            throw PageNotFoundException::forPageNotFound('Pesanan tidak ditemukan.');
        }

        if ($order['status'] !== 'pending_payment') {
            return redirect()->back()->with('error', 'Pesanan ini tidak menunggu pembayaran.');
        }

        
        $validation = service('validation');
        $validation->setRules([
            'proof' => [
                'label' => 'Bukti pembayaran',
                'rules' => 'uploaded[proof]|max_size[proof,2048]|is_image[proof]|ext_in[proof,png,jpg,jpeg]',
            ],
        ]);

        if (! $validation->withRequest($this->request)->run()) {
            return redirect()->back()->with('errors', $validation->getErrors());
        }

        $file = $this->request->getFile('proof');

        if (! $file->isValid()) {
            return redirect()->back()->with('error', 'Unggahan tidak valid.');
        }

        try {
            $filename = (new FileUploader())->storeImage($file, 'payments');
        } catch (\RuntimeException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        try {
            (new OrderService())->uploadProof($orderId, (int) session('user_id'), $filename);
        } catch (\App\Libraries\OrderException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        return redirect()->to(url_to('order.show', $orderId))->with('success', 'Bukti pembayaran diunggah. Menunggu verifikasi admin.');
    }

    
    public function proof(int $paymentId)
    {
        $payment = (new PaymentModel())->find($paymentId);

        $isOwner = $payment !== null && (int) $payment['user_id'] === (int) session('user_id');

        if ($payment === null || (! $isOwner && session()->get('role') !== 'admin')) {
            throw PageNotFoundException::forPageNotFound();
        }

        return \Config\Services::response()
            ->download(FileUploader::path('payments', $payment['proof']), null);
    }
}
