<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProductModel;

class Stock extends BaseController
{
    public function index(): string
    {
        $products = new ProductModel();

        return view('admin/stock/index', [
            'products' => $products->select('products.*, categories.name AS category')
                ->join('categories', 'categories.id = products.category_id')
                ->orderBy('products.stock', 'ASC')
                ->findAll(),
        ]);
    }

    public function update()
    {
        $rules = [
            'product_id' => 'required|is_natural_no_zero',
            'stock'      => 'required|is_natural',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->with('errors', service('validation')->getErrors());
        }

        $products = new ProductModel();
        $product  = $products->find((int) $this->request->getPost('product_id'));

        if ($product === null) {
            return redirect()->back()->with('error', 'Produk tidak ditemukan.');
        }

        $products->update($product['id'], ['stock' => (int) $this->request->getPost('stock')]);

        return redirect()->back()->with('success', sprintf('Stok %s diperbarui menjadi %d.', $product['name'], (int) $this->request->getPost('stock')));
    }
}
