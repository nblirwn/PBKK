<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\FileUploader;
use App\Models\CategoryModel;
use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Product extends BaseController
{
    public function index(): string
    {
        $products = new ProductModel();
        $builder  = $products->select('products.*, categories.name AS category')
            ->join('categories', 'categories.id = products.category_id')
            ->orderBy('products.created_at', 'DESC');

        if ($this->request->getGet('category')) {
            $builder->where('products.category_id', (int) $this->request->getGet('category'));
        }

        if ($this->request->getGet('status')) {
            $builder->where('products.status', $this->request->getGet('status'));
        }

        return view('admin/products/index', [
            'products'   => $builder->find(),
            'categories' => (new CategoryModel())->findAll(),
        ]);
    }

    public function create(): string
    {
        return view('admin/products/form', ['product' => null]);
    }

    public function store()
    {
        if ($redirect = $this->save(null)) {
            return $redirect;
        }

        return redirect()->back()->withInput()->with('errors', service('validation')->getErrors());
    }

    public function edit(int $id): string
    {
        $product = (new ProductModel())->find($id);

        if ($product === null) {
            throw PageNotFoundException::forPageNotFound('Produk tidak ditemukan.');
        }

        return view('admin/products/form', ['product' => $product]);
    }

    public function update(int $id)
    {
        if ($redirect = $this->save($id)) {
            return $redirect;
        }

        return redirect()->back()->withInput()->with('errors', service('validation')->getErrors());
    }

    
    public function delete(int $id)
    {
        $products = new ProductModel();
        $product  = $products->find($id);

        if ($product === null) {
            throw PageNotFoundException::forPageNotFound('Produk tidak ditemukan.');
        }

        $ordered = (new \App\Models\OrderItemModel())->where('product_id', $id)->countAllResults();

        if ($ordered > 0) {
            $products->update($id, ['status' => 'nonaktif']);

            return redirect()->back()->with('success', sprintf('%s pernah dipesan, sehingga hanya dinonaktifkan.', $product['name']));
        }

        $products->delete($id);

        return redirect()->back()->with('success', sprintf('%s dihapus.', $product['name']));
    }

    private function save(?int $id)
    {
        $rules = [
            'name'        => 'required|max_length[150]',
            'price'       => 'required|is_natural_no_zero',
            'stock'       => 'required|is_natural',
            'category_id' => 'required|is_natural_no_zero',
            'description' => 'permit_empty|max_length[2000]',
        ];

        if (! $this->validate($rules)) {
            return null;
        }

        $products = new ProductModel();
        $name     = $this->request->getPost('name');
        $photo    = $this->request->getFile('photo');

        $data = [
            'name'        => $name,
            'slug'        => $products->uniqueSlug($name, $id),
            'price'       => (int) $this->request->getPost('price'),
            'stock'       => (int) $this->request->getPost('stock'),
            'category_id' => (int) $this->request->getPost('category_id'),
            'description' => $this->request->getPost('description'),
            'status'      => $this->request->getPost('status') === 'nonaktif' ? 'nonaktif' : 'aktif',
            'featured'    => $this->request->getPost('featured') ? 1 : 0,
        ];

        
        if ($photo !== null && $photo->isValid() && $photo->getSize() > 0) {
            try {
                $data['photo'] = (new FileUploader())->storeImage($photo, 'products');
            } catch (\RuntimeException $e) {
                return null;
            }
        }

        if ($id === null) {
            $data['sold']       = 0;
            $data['created_at'] = date('Y-m-d H:i:s');
            $products->insert($data);
            $message = 'Produk ditambahkan.';
        } else {
            $products->update($id, $data);
            $message = 'Produk diperbarui.';
        }

        return redirect()->to(url_to('admin.product.index'))->with('success', $message);
    }
}
