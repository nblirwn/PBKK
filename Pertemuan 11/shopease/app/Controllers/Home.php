<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;

class Home extends BaseController
{
    public function index(): string
    {
        $products = new ProductModel();

        return view('frontend/home', [
            'categories'    => (new CategoryModel())->withProductCounts(),
            'featured'      => $products->featured(4),
            'bestSellers'   => $products->bestSellers(4),
            'latest'        => $products->latest(8),
        ]);
    }
}
