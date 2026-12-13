<?php

if (! function_exists('rupiah')) {
    
    function rupiah(int|float|null $amount): string
    {
        return 'Rp' . number_format((float) $amount, 0, ',', '.');
    }
}

if (! function_exists('order_badge')) {
    
    function order_badge(string $status): string
    {
        return match ($status) {
            'pending_payment'      => 'bg-warning text-dark',
            'waiting_verification' => 'bg-info text-dark',
            'processing'           => 'bg-primary',
            'shipped'              => 'bg-secondary',
            'completed'            => 'bg-success',
            'cancelled'            => 'bg-danger',
            default                => 'bg-secondary',
        };
    }
}

if (! function_exists('order_label')) {
    
    function order_label(string $status): string
    {
        return match ($status) {
            'pending_payment'      => 'Menunggu Pembayaran',
            'waiting_verification' => 'Menunggu Verifikasi',
            'processing'           => 'Diproses',
            'shipped'              => 'Dikirim',
            'completed'            => 'Selesai',
            'cancelled'            => 'Dibatalkan',
            default                => ucfirst($status),
        };
    }
}

if (! function_exists('payment_badge')) {
    
    function payment_badge(string $status): string
    {
        return match ($status) {
            'belum_bayar'          => 'bg-secondary',
            'waiting_verification' => 'bg-info text-dark',
            'verified'             => 'bg-success',
            'rejected'             => 'bg-danger',
            default                => 'bg-secondary',
        };
    }
}

if (! function_exists('payment_label')) {
    
    function payment_label(string $status): string
    {
        return match ($status) {
            'belum_bayar'          => 'Belum Dibayar',
            'waiting_verification' => 'Menunggu Verifikasi',
            'verified'             => 'Terverifikasi',
            'rejected'             => 'Ditolak',
            default                => ucfirst($status),
        };
    }
}

if (! function_exists('field_error')) {
    
    function field_error(string $field): string
    {
        return service('validation')->getError($field) ?? '';
    }
}
