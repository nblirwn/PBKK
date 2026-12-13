<?php

namespace App\Controllers;

use App\Libraries\Catalog;
use CodeIgniter\Controller;

class Home extends Controller
{
    public function index(): string
    {
        $products = Catalog::products();

        return view('frontend/home', [
            'categories'    => Catalog::categories(),
            'categoryCount' => Catalog::categoryCounts(),
            'featured'      => array_values(array_filter($products, static fn ($p) => $p['featured'])),
            'latest'        => array_slice($products, 0, 8),
        ]);
    }
}
