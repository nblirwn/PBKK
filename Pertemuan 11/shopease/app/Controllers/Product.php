<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Product extends BaseController
{
    public function index(): string
    {
        $request = service('request');

        $keyword  = trim((string) $request->getGet('q'));
        $category = (string) $request->getGet('category');
        $sort     = (string) $request->getGet('sort') ?: 'terbaru';

        $categories = (new CategoryModel())->withProductCounts();

        $categoryId = null;
        if ($category !== '') {
            $found = null;
            foreach ($categories as $row) {
                if ($row['slug'] === $category) {
                    $found = $row;
                }
            }

            if ($found === null) {
                throw PageNotFoundException::forPageNotFound('Kategori tidak ditemukan.');
            }

            $categoryId = (int) $found['id'];
        }

        $products = new ProductModel();
        $result   = $products->catalog(['q' => $keyword, 'category_id' => $categoryId], $sort, 8);

        return view('frontend/products/index', [
            'products'   => $result['products'],
            'pager'      => $result['pager'],
            'keyword'    => $keyword,
            'category'   => $category,
            'sort'       => $sort,
            'categories' => $categories,
        ]);
    }

    public function show(string $slug): string
    {
        $products = new ProductModel();
        $product  = $products->findBySlug($slug);

        if ($product === null || $product['status'] !== 'aktif') {
            throw PageNotFoundException::forPageNotFound('Produk tidak ditemukan atau sudah tidak dijual.');
        }

        return view('frontend/products/show', [
            'product' => $product,
            'related' => $products->related((int) $product['category_id'], (int) $product['id']),
        ]);
    }

    public function category(string $slug)
    {
        if ((new CategoryModel())->findBySlug($slug) === null) {
            throw PageNotFoundException::forPageNotFound('Kategori tidak ditemukan.');
        }

        return redirect()->to(url_to('catalog') . '?' . http_build_query(['category' => $slug]));
    }
}
