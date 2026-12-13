<?php

namespace App\Controllers;

use App\Libraries\OrderService;
use App\Models\CartItemModel;
use App\Models\ProductModel;

class Cart extends BaseController
{
    public function index(): string
    {
        $cart = new CartItemModel();
        $items = $cart->forUser(session('user_id'));

        $subtotal = 0;
        $issues   = [];

        foreach ($items as &$item) {
            
            if ((int) $item['qty'] > (int) $item['stock']) {
                $item['qty'] = (int) $item['stock'];
                $issues[]    = sprintf('Jumlah %s disesuaikan menjadi %d sesuai stok.', $item['name'], $item['stock']);
            }

            $item['line_total'] = (int) $item['price'] * (int) $item['qty'];
            $subtotal += $item['line_total'];
        }

        return view('frontend/cart/index', [
            'items'         => $items,
            'subtotal'      => $subtotal,
            'shippingCost'  => OrderService::SHIPPING_COST,
            'total'         => $subtotal + OrderService::SHIPPING_COST,
            'issues'        => $issues,
        ]);
    }

    public function add()
    {
        $rules = [
            'product_id' => 'required|is_natural_no_zero',
            'qty'        => 'required|is_natural_no_zero',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->with('error', 'Data tidak valid.');
        }

        $productId = (int) $this->request->getPost('product_id');
        $qty       = (int) $this->request->getPost('qty');

        $product = (new ProductModel())->find($productId);

        if ($product === null || $product['status'] !== 'aktif') {
            return redirect()->back()->with('error', 'Produk tidak tersedia.');
        }

        
        if ($qty > (int) $product['stock']) {
            return redirect()->back()->with('error', sprintf('Stok %s tinggal %d pcs.', $product['name'], $product['stock']));
        }

        (new CartItemModel())->addItem(session('user_id'), $productId, $qty);

        if ($this->request->getPost('buy_now')) {
            return redirect()->to(url_to('checkout'))->with('success', 'Produk ditambahkan ke keranjang.');
        }

        return redirect()->to(url_to('cart'))->with('success', 'Produk ditambahkan ke keranjang.');
    }

    public function update(int $itemId)
    {
        $qty = (int) $this->request->getPost('qty');

        if ($qty < 1) {
            return redirect()->back()->with('error', 'Jumlah minimal 1.');
        }

        $cart = new CartItemModel();
        $item = $cart->find($itemId);

        if ($item === null || (int) $item['user_id'] !== (int) session('user_id')) {
            return redirect()->back()->with('error', 'Item keranjang tidak ditemukan.');
        }

        $product = (new ProductModel())->find($item['product_id']);

        if ($product === null || $qty > (int) $product['stock']) {
            return redirect()->back()->with('error', sprintf('Stok %s tinggal %d pcs.', $product['name'], $product['stock'] ?? 0));
        }

        $cart->updateQty(session('user_id'), $itemId, $qty);

        return redirect()->to(url_to('cart'))->with('success', 'Keranjang diperbarui.');
    }

    public function remove(int $itemId)
    {
        (new CartItemModel())->removeItem(session('user_id'), $itemId);

        return redirect()->to(url_to('cart'))->with('success', 'Item dihapus dari keranjang.');
    }
}
