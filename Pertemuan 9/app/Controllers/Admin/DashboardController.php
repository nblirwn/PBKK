<?php

namespace App\Controllers\Admin;

use App\Models\BookingModel;
use App\Models\CategoryModel;
use App\Models\UserModel;
use App\Models\VenueModel;
use App\Controllers\BaseController;

class DashboardController extends BaseController
{
    public function index(): string
    {
        $monthly  = model(BookingModel::class)->monthlyCounts(6);
        $category = model(CategoryModel::class)->withVenueCount();

        $pending = model(BookingModel::class)->withRelations()->where('bookings.status', 'pending')->orderBy('booking_date')->limit(5)->findAll();

        return view('admin/dashboard', [
            'title'        => 'Dashboard Pengelola',
            'stats'        => [
                'venues'   => model(VenueModel::class)->countAll(),
                'categori' => count($category),
                'members'  => model(UserModel::class)->where('role', 'member')->countAllResults(),
                'pending'  => model(BookingModel::class)->where('status', 'pending')->countAllResults(),
            ],
            'monthly'      => [
                'labels' => array_map('month_label', array_keys($monthly)),
                'totals' => array_values($monthly),
            ],
            'categories'   => $category,
            'pendingToday' => $pending,
        ]);
    }
}
