<?php

use CodeIgniter\I18n\Time;

if (! function_exists('rupiah')) {
    function rupiah($amount): string
    {
        return 'Rp' . number_format((float) $amount, 0, ',', '.');
    }
}

if (! function_exists('role_label')) {
    function role_label(?string $role): string
    {
        return match ($role) {
            'admin'  => 'Admin',
            'member' => 'Member',
            default  => ucfirst((string) $role),
        };
    }
}

if (! function_exists('booking_badge')) {
    function booking_badge(?string $status): string
    {
        return match ($status) {
            'pending'   => 'warning text-dark',
            'approved'  => 'success',
            'rejected'  => 'danger',
            'completed' => 'primary',
            'cancelled' => 'secondary',
            default     => 'secondary',
        };
    }
}

if (! function_exists('booking_label')) {
    function booking_label(?string $status): string
    {
        return match ($status) {
            'pending'   => 'Pending',
            'approved'  => 'Approved',
            'rejected'  => 'Rejected',
            'completed' => 'Completed',
            'cancelled' => 'Cancelled',
            default     => ucfirst((string) $status),
        };
    }
}

if (! function_exists('month_label')) {
    function month_label(string $key): string
    {
        [$year, $month] = array_pad(explode('-', $key, 2), 2, '01');

        return date('M Y', mktime(0, 0, 0, (int) $month, 1, (int) $year));
    }
}

if (! function_exists('format_datetime')) {
    function format_datetime(?string $value): string
    {
        if ($value === null || $value === '') {
            return '-';
        }

        return Time::parse($value, 'Asia/Jakarta')->toLocalizedString('d MMM Y, HH.mm');
    }
}
