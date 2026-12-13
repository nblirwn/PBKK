<?php

namespace App\Controllers;

use App\Config\Site;
use App\Models\BookingModel;
use App\Models\CategoryModel;
use App\Models\VenueModel;
use App\Controllers\BaseController;

class HomeController extends BaseController
{
    public function index(): string
    {
        $categories = model(CategoryModel::class)->withVenueCount();

        return view('home/index', [
            'title'      => 'Beranda',
            'site'       => config(Site::class),
            'categories' => $categories,
            'venues'     => model(VenueModel::class)->withCategory()->orderBy('venues.id', 'DESC')->limit(6)->findAll(),
            'stats'      => [
                'venues'   => model(VenueModel::class)->countAll(),
                'bookings' => model(BookingModel::class)->countAll(),
            ],
        ]);
    }
}
