<?php

namespace App\Libraries;

use App\Models\CartItemModel;
use App\Models\OrderItemModel;
use App\Models\OrderModel;
use App\Models\OrderStatusLogModel;
use App\Models\PaymentModel;
use App\Models\ProductModel;
use App\Models\ShipmentModel;


class OrderService
{
    public const SHIPPING_COST = 15000;

    private OrderModel $orders;
    private OrderItemModel $items;
    private OrderStatusLogModel $logs;
    private ProductModel $products;
    private PaymentModel $payments;
    private ShipmentModel $shipments;
    private CartItemModel $cart;

    public function __construct()
    {
        $this->orders    = new OrderModel();
        $this->items     = new OrderItemModel();
        $this->logs      = new OrderStatusLogModel();
        $this->products  = new ProductModel();
        $this->payments  = new PaymentModel();
        $this->shipments = new ShipmentModel();
        $this->cart      = new CartItemModel();
    }

    
    public function createOrder(int $userId, int $addressId, string $addressText): array
    {
        $cartItems = $this->cart->forUser($userId);

        if ($cartItems === []) {
            throw new OrderException('Keranjang belanja kosong.');
        }

        $db = db_connect();
        $db->transBegin();

        try {
            $subtotal = 0;
            $lines    = [];

            foreach ($cartItems as $item) {
                if ((int) $item['qty'] > (int) $item['stock']) {
                    throw new OrderException(
                        sprintf('Stok %s tinggal %d pcs.', $item['name'], $item['stock'])
                    );
                }

                
                if (! $this->products->reduceStock((int) $item['product_id'], (int) $item['qty'])) {
                    throw new OrderException(
                        sprintf('Stok %s tinggal %d pcs.', $item['name'], $item['stock'])
                    );
                }

                $lines[] = [
                    'product_id'   => $item['product_id'],
                    'product_name' => $item['name'], 
                    'price'        => $item['price'], 
                    'qty'          => $item['qty'],
                ];

                $subtotal += (int) $item['price'] * (int) $item['qty'];
            }

            $orderId = $this->orders->insert([
                'user_id'          => $userId,
                'code'             => $this->orders->generateCode(),
                'status'           => 'pending_payment',
                'subtotal'         => $subtotal,
                'shipping_cost'    => self::SHIPPING_COST,
                'total'            => $subtotal + self::SHIPPING_COST,
                'shipping_address' => $addressText, 
            ], true);

            foreach ($lines as $line) {
                $line['order_id'] = $orderId;
                $this->items->insert($line);
            }

            $this->log($orderId, 'pending_payment', 'Pesanan dibuat.', $userId);
            $this->cart->clear($userId);

            $db->transCommit();

            return $this->orders->find($orderId);
        } catch (\Throwable $e) {
            $db->transRollback();
            throw $e;
        }
    }

    
    public function uploadProof(int $orderId, int $userId, string $proofFile): void
    {
        $order = $this->orders->find($orderId);

        if ($order === null || (int) $order['user_id'] !== $userId) {
            throw new OrderException('Pesanan tidak ditemukan.');
        }

        if (! $this->orders->canTransition($order['status'], 'waiting_verification')) {
            throw new OrderException('Pesanan ini tidak bisa menerima bukti pembayaran.');
        }

        $this->payments->insert([
            'order_id' => $orderId,
            'user_id'  => $userId,
            'amount'   => $order['total'],
            'proof'    => $proofFile,
            'status'   => 'waiting_verification',
        ]);

        $this->transition($orderId, 'waiting_verification', 'Bukti pembayaran diunggah.', $userId);
    }

    
    public function approvePayment(int $paymentId, int $adminId): void
    {
        $payment = $this->payments->find($paymentId);

        if ($payment === null || $payment['status'] !== 'waiting_verification') {
            throw new OrderException('Pembayaran tidak ditemukan atau sudah diproses.');
        }

        $this->payments->update($paymentId, [
            'status'      => 'verified',
            'verified_by' => $adminId,
            'verified_at' => date('Y-m-d H:i:s'),
        ]);

        $this->transition((int) $payment['order_id'], 'processing', 'Pembayaran disetujui.', $adminId);
    }

    
    public function rejectPayment(int $paymentId, int $adminId, string $note): void
    {
        $payment = $this->payments->find($paymentId);

        if ($payment === null || $payment['status'] !== 'waiting_verification') {
            throw new OrderException('Pembayaran tidak ditemukan atau sudah diproses.');
        }

        $this->payments->update($paymentId, [
            'status' => 'rejected',
            'note'   => $note,
        ]);

        $this->transition((int) $payment['order_id'], 'pending_payment', 'Pembayaran ditolak: ' . $note, $adminId);
    }

    
    public function shipOrder(int $orderId, string $courier, string $trackingNumber, int $actorId): void
    {
        if ($this->shipments->forOrder($orderId) !== null) {
            throw new OrderException('Pesanan sudah dikirim.');
        }

        $this->shipments->insert([
            'order_id'        => $orderId,
            'courier'         => $courier,
            'tracking_number' => $trackingNumber,
            'shipped_at'      => date('Y-m-d H:i:s'),
        ]);

        $this->transition($orderId, 'shipped', 'Paket dikirim via ' . $courier . ' (' . $trackingNumber . ').', $actorId);
    }

    
    public function completeOrder(int $orderId, int $userId): void
    {
        $order = $this->orders->find($orderId);

        if ($order === null || (int) $order['user_id'] !== $userId) {
            throw new OrderException('Pesanan tidak ditemukan.');
        }

        $this->transition($orderId, 'completed', 'Pesanan diterima oleh pembeli.', $userId);
    }

    
    public function cancelOrder(int $orderId, int $actorId, string $note = ''): void
    {
        $order = $this->orders->find($orderId);

        if ($order === null) {
            throw new OrderException('Pesanan tidak ditemukan.');
        }

        $orderItems = $this->items->forOrder($orderId);

        foreach ($orderItems as $item) {
            if ($item['product_id'] !== null) {
                $this->products->restoreStock((int) $item['product_id'], (int) $item['qty']);
            }
        }

        $this->transition($orderId, 'cancelled', $note !== '' ? $note : 'Pesanan dibatalkan.', $actorId);
    }

    
    public function transition(int $orderId, string $to, string $note, int $actorId): void
    {
        $order = $this->orders->find($orderId);

        if ($order === null) {
            throw new OrderException('Pesanan tidak ditemukan.');
        }

        if (! $this->orders->canTransition($order['status'], $to)) {
            throw new OrderException(
                sprintf('Perubahan status dari %s ke %s tidak diizinkan.', $order['status'], $to)
            );
        }

        $this->orders->update($orderId, ['status' => $to]);
        $this->log($orderId, $to, $note, $actorId);
    }

    private function log(int $orderId, string $status, string $note, int $userId): void
    {
        $this->logs->insert([
            'order_id' => $orderId,
            'status'   => $status,
            'note'     => $note,
            'user_id'  => $userId,
        ]);
    }
}
