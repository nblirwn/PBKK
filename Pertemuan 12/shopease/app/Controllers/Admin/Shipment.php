<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\OrderService;
use App\Models\OrderModel;

class Shipment extends BaseController
{
    public function index(): string
    {
        return view('admin/shipments/index', [
            'queue'     => (new \App\Models\ShipmentModel())->queue(),
            'inTransit' => (new \App\Models\ShipmentModel())->inTransit(),
        ]);
    }

    public function store()
    {
        $rules = [
            'order_id'       => 'required|is_natural_no_zero',
            'courier'        => 'required|max_length[50]',
            'tracking_number' => 'required|max_length[50]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->with('errors', service('validation')->getErrors());
        }

        try {
            (new OrderService())->shipOrder(
                (int) $this->request->getPost('order_id'),
                $this->request->getPost('courier'),
                $this->request->getPost('tracking_number'),
                (int) session('user_id')
            );
        } catch (\App\Libraries\OrderException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        return redirect()->to(url_to('admin.shipment.index'))->with('success', 'Pesanan ditandai dikirim.');
    }
}
