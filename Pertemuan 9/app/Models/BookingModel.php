<?php

namespace App\Models;

use CodeIgniter\Model;

class BookingModel extends Model
{
    protected $table         = 'bookings';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['user_id', 'venue_id', 'booking_date', 'start_time', 'duration_hours', 'status', 'note'];
    protected $useTimestamps = true;

    public const TRANSITIONS = [
        'pending'  => ['approved', 'rejected', 'cancelled'],
        'approved' => ['completed', 'cancelled'],
    ];

    protected $validationRules = [
        'venue_id'       => 'required|is_natural_no_zero|is_not_unique[venues.id]',
        'booking_date'   => 'required|valid_date[Y-m-d]',
        'start_time'     => 'required|regex_match[/^([01]\d|2[0-3]):[0-5]\d$/]',
        'duration_hours' => 'required|is_natural_no_zero|less_than_equal_to[12]',
    ];

    public function withRelations(): static
    {
        return $this->select('bookings.*, users.name AS user_name, venues.name AS venue_name, venues.price_per_hour')
            ->join('users', 'users.id = bookings.user_id', 'left')
            ->join('venues', 'venues.id = bookings.venue_id', 'left');
    }

    public function forUser(int $userId, ?string $status = null): array
    {
        $this->withRelations()->where('bookings.user_id', $userId);

        if ($status !== null && $status !== '') {
            $this->where('bookings.status', $status);
        }

        return $this->orderBy('bookings.booking_date', 'DESC')
            ->orderBy('bookings.start_time', 'DESC')
            ->findAll();
    }

    public function findOwned(int $bookingId, int $userId): ?array
    {
        return $this->withRelations()
            ->where('bookings.id', $bookingId)
            ->where('bookings.user_id', $userId)
            ->first();
    }

    public function hasConflict(int $venueId, string $date, string $start, int $duration, ?int $ignoreId = null): bool
    {
        $endMinutes = ((int) substr($start, 0, 2) * 60) + (int) substr($start, 3, 2) + ($duration * 60);

        $rows = $this->withRelations()
            ->select('bookings.id, bookings.start_time, bookings.duration_hours')
            ->where('bookings.venue_id', $venueId)
            ->where('bookings.booking_date', $date)
            ->whereIn('bookings.status', ['pending', 'approved', 'completed'])
            ->findAll();

        foreach ($rows as $row) {
            if ($ignoreId !== null && (int) $row['id'] === $ignoreId) {
                continue;
            }

            $busyStart = ((int) substr($row['start_time'], 0, 2) * 60) + (int) substr($row['start_time'], 3, 2);
            $busyEnd   = $busyStart + ((int) $row['duration_hours'] * 60);

            if ($endMinutes > $busyStart && $busyEnd > ((int) substr($start, 0, 2) * 60) + (int) substr($start, 3, 2)) {
                return true;
            }
        }

        return false;
    }

    public function monthlyCounts(int $months = 6): array
    {
        $start = date('Y-m', strtotime("-{$months} months +1 month"));

        $rows = $this->select("substr(booking_date, 1, 7) AS ym, COUNT(*) AS total")
            ->where('booking_date >=', $start . '-01')
            ->groupBy('ym')
            ->orderBy('ym')
            ->findAll();

        $result = [];

        for ($i = $months - 1; $i >= 0; $i--) {
            $key = date('Y-m', strtotime("-{$i} months"));
            $result[$key] = 0;
        }

        foreach ($rows as $row) {
            if (array_key_exists($row['ym'], $result)) {
                $result[$row['ym']] = (int) $row['total'];
            }
        }

        return $result;
    }
}
