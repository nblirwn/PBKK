<?php

namespace App\Controllers\Member;

use App\Config\Site;
use App\Models\BookingModel;
use App\Models\VenueModel;
use App\Controllers\BaseController;

class DashboardController extends BaseController
{
    public function index(): string
    {
        $userId = (int) session('user_id');

        return view('member/dashboard', [
            'title'   => 'Dashboard Penyewa',
            'site'    => config(Site::class),
            'stats'   => [
                'total'    => model(BookingModel::class)->where('user_id', $userId)->countAllResults(),
                'pending'  => model(BookingModel::class)->where(['user_id' => $userId, 'status' => 'pending'])->countAllResults(),
                'approved' => model(BookingModel::class)->where(['user_id' => $userId, 'status' => 'approved'])->countAllResults(),
            ],
            'upcoming' => model(BookingModel::class)->withRelations()
                ->where('bookings.user_id', $userId)
                ->whereIn('bookings.status', ['pending', 'approved'])
                ->orderBy('bookings.booking_date')
                ->orderBy('bookings.start_time')
                ->limit(5)
                ->findAll(),
            'venues'  => model(VenueModel::class)->withCategory()->orderBy('venues.name')->limit(5)->findAll(),
        ]);
    }
}
