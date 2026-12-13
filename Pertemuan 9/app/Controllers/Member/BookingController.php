<?php

namespace App\Controllers\Member;

use App\Config\Site;
use App\Models\BookingModel;
use App\Models\VenueModel;
use App\Controllers\BaseController;
use CodeIgniter\Exceptions\PageNotFoundException;

class BookingController extends BaseController
{
    public function index(): string
    {
        $status = (string) $this->request->getGet('status');

        return view('member/bookings/index', [
            'title'    => 'Riwayat Booking Saya',
            'bookings' => model(BookingModel::class)->forUser((int) session('user_id'), $status),
            'status'   => $status,
        ]);
    }

    public function new(int $venueId): string
    {
        $venue = model(VenueModel::class)->find($venueId);

        if ($venue === null) {
            throw PageNotFoundException::forPageNotFound('Venue not found.');
        }

        return view('member/bookings/form', [
            'title' => 'Booking: ' . $venue['name'],
            'venue' => $venue,
            'site'  => config(Site::class),
            'booking' => null,
        ]);
    }

    public function create()
    {
        $site  = config(Site::class);
        $model = model(BookingModel::class);

        $data = [
            'user_id'        => (int) session('user_id'),
            'venue_id'       => (int) $this->request->getPost('venue_id'),
            'booking_date'   => (string) $this->request->getPost('booking_date'),
            'start_time'     => (string) $this->request->getPost('start_time'),
            'duration_hours' => (int) $this->request->getPost('duration_hours'),
            'status'         => 'pending',
            'note'           => trim((string) $this->request->getPost('note')),
        ];

        $venue = model(VenueModel::class)->find($data['venue_id']);

        if ($venue === null) {
            return redirect()->to('venues')->with('error', 'Venue not found.');
        }

        if (! $model->validate($data)) {
            return redirect()->back()->withInput()->with('errors', $model->errors());
        }

        if ($data['booking_date'] < date('Y-m-d')) {
            return redirect()->back()->withInput()->with('error', 'The booking date cannot be in the past.');
        }

        if ($data['duration_hours'] > $site->maxDurationHours) {
            return redirect()->back()->withInput()->with('error', 'Durasi maksimal ' . $site->maxDurationHours . ' hours per booking.');
        }

        $activeCount = $model->where('user_id', $data['user_id'])->whereIn('status', ['pending', 'approved'])->countAllResults();

        if ($activeCount >= $site->maxActiveBookings) {
            return redirect()->back()->withInput()->with('error', 'You still have ' . $activeCount . ' active bookings, the limit is ' . $site->maxActiveBookings . ').');
        }

        if ($model->hasConflict($data['venue_id'], $data['booking_date'], $data['start_time'], $data['duration_hours'])) {
            return redirect()->back()->withInput()->with('error', 'That schedule overlaps another booking. Pick a different time.');
        }

        $model->insert($data);

        return redirect()->to('member/bookings')->with('success', 'Booking submitted and awaiting admin approval.');
    }

    public function cancel(int $id)
    {
        $model  = model(BookingModel::class);
        $booking = $model->findOwned($id, (int) session('user_id'));

        if ($booking === null) {
            throw PageNotFoundException::forPageNotFound('Booking not found.');
        }

        if ($booking['status'] !== 'pending') {
            return redirect()->back()->with('error', 'Only pending bookings can be cancelled.');
        }

        $model->update($id, ['status' => 'cancelled']);

        return redirect()->back()->with('success', 'Booking cancelled.');
    }
}
