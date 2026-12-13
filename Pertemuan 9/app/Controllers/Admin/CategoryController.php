<?php

namespace App\Controllers\Admin;

use App\Models\CategoryModel;
use App\Controllers\BaseController;

class CategoryController extends BaseController
{
    public function index(): string
    {
        return view('admin/categories/index', [
            'title'      => 'Kategori Lapangan',
            'categories' => model(CategoryModel::class)->withVenueCount(),
        ]);
    }

    public function create()
    {
        $data = ['name' => trim((string) $this->request->getPost('name'))];

        if (! model(CategoryModel::class)->insert($data)) {
            return redirect()->back()->withInput()->with('errors', model(CategoryModel::class)->errors());
        }

        return redirect()->to('admin/categories')->with('success', 'Category added.');
    }

    public function delete(int $id)
    {
        $category = model(CategoryModel::class)->find($id);

        if ($category === null) {
            return redirect()->to('admin/categories')->with('error', 'Category not found.');
        }

        $venueCount = model(\App\Models\VenueModel::class)->where('category_id', $id)->countAllResults();

        if ($venueCount > 0) {
            return redirect()->to('admin/categories')->with('error', 'This category still has ' . $venueCount . ' venues and cannot be deleted.');
        }

        model(CategoryModel::class)->delete($id);

        return redirect()->to('admin/categories')->with('success', 'Category deleted.');
    }
}
