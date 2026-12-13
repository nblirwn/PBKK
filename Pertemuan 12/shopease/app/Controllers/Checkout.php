<?php

namespace App\Controllers;

use App\Libraries\OrderService;
use App\Models\AddressModel;
use App\Models\CartItemModel;

class Checkout extends BaseController
{
    public function index(): string
    {
        $cart  = new CartItemModel();
        $items = $cart->forUser(session('user_id'));

        if ($items === []) {
            return redirect()->to(url_to('cart'))->with('error', 'Keranjang belanja kosong.');
        }

        $addresses = (new AddressModel())->forUser(session('user_id'));

        if ($addresses === []) {
            return redirect()->to(url_to('address.create'))->with('error', 'Tambahkan alamat pengiriman terlebih dahulu.');
        }

        $subtotal = 0;
        $problems = [];

        foreach ($items as $item) {
            if ((int) $item['qty'] > (int) $item['stock']) {
                $problems[] = sprintf('Stok %s tinggal %d pcs, kurangi jumlah di keranjang.', $item['name'], $item['stock']);
            }

            $subtotal += (int) $item['price'] * (int) $item['qty'];
        }

        return view('frontend/checkout/index', [
            'items'        => $items,
            'addresses'    => $addresses,
            'subtotal'     => $subtotal,
            'shippingCost' => OrderService::SHIPPING_COST,
            'total'        => $subtotal + OrderService::SHIPPING_COST,
            'problems'     => $problems,
        ]);
    }

    public function store()
    {
        if (! $this->validate(['address_id' => 'required|is_natural_no_zero'])) {
            return redirect()->back()->with('error', 'Pilih alamat pengiriman.');
        }

        $addresses = new AddressModel();
        $address   = $addresses->find((int) $this->request->getPost('address_id'));

        if ($address === null || (int) $address['user_id'] !== (int) session('user_id')) {
            return redirect()->back()->with('error', 'Alamat tidak ditemukan.');
        }

        $addressText = sprintf(
            "%s (%s, %s)\n%s, %s %s",
            $address['receiver'],
            $address['label'],
            $address['phone'],
            $address['address'],
            $address['city'],
            $address['postal_code']
        );

        try {
            $order = (new OrderService())->createOrder((int) session('user_id'), (int) $address['id'], $addressText);
        } catch (\App\Libraries\OrderException $e) {
            return redirect()->to(url_to('cart'))->with('error', $e->getMessage());
        }

        return redirect()->to(url_to('order.show', $order['id']))->with('success', 'Pesanan berhasil dibuat. Silakan unggah bukti pembayaran.');
    }
}
