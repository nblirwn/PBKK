<?php

namespace App\Controllers\Admin;

use App\Models\BookingModel;
use App\Controllers\BaseController;

class BookingController extends BaseController
{
    public function index(): string
    {
        $status = (string) $this->request->getGet('status');

        $query = model(BookingModel::class)->withRelations()->orderBy('bookings.booking_date', 'DESC')->orderBy('bookings.start_time');

        if ($status !== '') {
            $query->where('bookings.status', $status);
        }

        return view('admin/bookings/index', [
            'title'   => 'Kelola Booking',
            'bookings' => $query->paginate(15),
            'pager'   => $query->pager,
            'status'  => $status,
            'counts'  => $this->statusCounts(),
        ]);
    }

    public function updateStatus(int $id)
    {
        $target = (string) $this->request->getPost('status');
        $model  = model(BookingModel::class);
        $booking = $model->find($id);

        if ($booking === null) {
            return redirect()->to('admin/bookings')->with('error', 'Booking not found.');
        }

        $allowed = BookingModel::TRANSITIONS[$booking['status']] ?? [];

        if (! in_array($target, $allowed, true)) {
            return redirect()->back()->with('error', 'Status cannot change from ' . booking_label($booking['status']) . ' to ' . booking_label($target) . '.');
        }

        $model->update($id, ['status' => $target]);

        return redirect()->back()->with('success', 'Booking #' . $id . ' is now ' . booking_label($target) . '.');
    }

    private function statusCounts(): array
    {
        $rows = model(BookingModel::class)->select('status, COUNT(*) AS total')->groupBy('status')->findAll();

        $counts = array_fill_keys(['pending', 'approved', 'completed', 'rejected', 'cancelled'], 0);

        foreach ($rows as $row) {
            $counts[$row['status']] = (int) $row['total'];
        }

        return $counts;
    }
}
