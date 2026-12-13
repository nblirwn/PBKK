<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrderModel;

class Report extends BaseController
{
    public function index(): string
    {
        [$from, $to, $status] = $this->filters();

        return view('admin/report/index', [
            'rows'   => (new OrderModel())->dailyReport($from, $to, $status),
            'from'   => $from,
            'to'     => $to,
            'status' => $status,
        ]);
    }

    
    public function csv()
    {
        [$from, $to, $status] = $this->filters();
        $rows = (new OrderModel())->dailyReport($from, $to, $status);

        $csv = "Tanggal,Jumlah Pesanan,Pendapatan\n";

        foreach ($rows as $row) {
            $csv .= sprintf(
                "%s,%d,%d\n",
                $this->sanitize($row['date']),
                (int) $row['orders'],
                (int) $row['revenue']
            );
        }

        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=UTF-8')
            ->setHeader('Content-Disposition', 'attachment; filename="laporan-' . $from . '-' . $to . '.csv"')
            ->setBody($csv);
    }

    
    private function sanitize(string $value): string
    {
        if (preg_match('/^[=+\-@\t\r]/', $value)) {
            return "'" . $value;
        }

        return str_replace('"', '""', $value);
    }

    private function filters(): array
    {
        $from = $this->request->getGet('from') ?: date('Y-m-01');
        $to   = $this->request->getGet('to') ?: date('Y-m-d');

        if (! preg_match('/^\d{4}-\d{2}-\d{2}$/', $from)) {
            $from = date('Y-m-01');
        }

        if (! preg_match('/^\d{4}-\d{2}-\d{2}$/', $to)) {
            $to = date('Y-m-d');
        }

        $status = (string) $this->request->getGet('status');

        return [$from, $to, $status !== '' ? $status : null];
    }
}
