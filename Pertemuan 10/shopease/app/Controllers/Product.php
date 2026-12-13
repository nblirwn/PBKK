<?php

namespace App\Controllers;

use App\Libraries\Catalog;
use CodeIgniter\Controller;
use CodeIgniter\Exceptions\PageNotFoundException;

class Product extends Controller
{
    public function index(): string
    {
        $request = service('request');

        $keyword  = trim((string) $request->getGet('q'));
        $category = (string) $request->getGet('category');
        $sort     = (string) $request->getGet('sort') ?: 'terbaru';
        $page     = max(1, (int) ($request->getGet('page') ?? 1));
        $perPage  = 8;

        $products = Catalog::products();

        if ($category !== '' && ($cat = Catalog::category($category)) !== null) {
            $products = Catalog::productsInCategory($cat['id']);
        }

        if ($keyword !== '') {
            $products = array_values(array_filter(
                $products,
                static fn ($p) => stripos($p['name'], $keyword) !== false
            ));
        }

        usort($products, match ($sort) {
            'termurah'  => static fn ($a, $b) => $a['price'] <=> $b['price'],
            'termahal'  => static fn ($a, $b) => $b['price'] <=> $a['price'],
            'nama'      => static fn ($a, $b) => strcmp($a['name'], $b['name']),
            default     => static fn ($a, $b) => $b['created_at'] <=> $a['created_at'],
        });

        $total      = count($products);
        $totalPages = max(1, (int) ceil($total / $perPage));
        $page       = min($page, $totalPages);
        $slice      = array_slice($products, ($page - 1) * $perPage, $perPage);

        return view('frontend/products/index', [
            'products'   => $slice,
            'total'      => $total,
            'keyword'    => $keyword,
            'category'   => $category,
            'sort'       => $sort,
            'page'       => $page,
            'perPage'    => $perPage,
            'totalPages' => $totalPages,
            'categories' => Catalog::categories(),
        ]);
    }

    public function show(string $slug): string
    {
        $product = Catalog::product($slug);

        if ($product === null) {
            throw PageNotFoundException::forPageNotFound('Produk tidak ditemukan atau sudah tidak dijual.');
        }

        $related = array_values(array_filter(
            Catalog::productsInCategory($product['category_id']),
            static fn ($p) => $p['id'] !== $product['id']
        ));

        return view('frontend/products/show', [
            'product' => $product,
            'related' => array_slice($related, 0, 4),
        ]);
    }

    public function category(string $slug)
    {
        if (Catalog::category($slug) === null) {
            throw PageNotFoundException::forPageNotFound('Kategori tidak ditemukan.');
        }

        return redirect()->to(base_url('products?' . http_build_query(['category' => $slug])));
    }
}
