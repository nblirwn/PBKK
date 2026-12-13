<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\ProductModel;

class Category extends BaseController
{
    public function index(): string
    {
        return view('admin/categories/index', [
            'categories' => (new CategoryModel())->withProductCounts(),
        ]);
    }

    public function store()
    {
        if (! $this->validate(['name' => 'required|max_length[100]'])) {
            return redirect()->back()->withInput()->with('errors', service('validation')->getErrors());
        }

        $categories = new CategoryModel();
        $name       = $this->request->getPost('name');

        $categories->insert([
            'name' => $name,
            'slug' => $categories->uniqueSlug($name),
            'icon' => $this->request->getPost('icon') ?: 'tag',
        ]);

        return redirect()->back()->with('success', 'Kategori ditambahkan.');
    }

    public function update(int $id)
    {
        if (! $this->validate(['name' => 'required|max_length[100]'])) {
            return redirect()->back()->withInput()->with('errors', service('validation')->getErrors());
        }

        $categories = new CategoryModel();
        $name       = $this->request->getPost('name');

        $categories->update($id, [
            'name' => $name,
            'slug' => $categories->uniqueSlug($name, $id),
        ]);

        return redirect()->back()->with('success', 'Kategori diperbarui.');
    }

    
    public function delete(int $id)
    {
        $categories = new CategoryModel();

        $productCount = (new ProductModel())->where('category_id', $id)->countAllResults();

        if ($productCount > 0) {
            return redirect()->back()->with('error', sprintf('Kategori tidak bisa dihapus karena masih memiliki %d produk.', $productCount));
        }

        $categories->delete($id);

        return redirect()->back()->with('success', 'Kategori dihapus.');
    }
}
