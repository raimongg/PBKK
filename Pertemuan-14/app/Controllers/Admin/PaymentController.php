<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PaymentModel;

class PaymentController extends BaseController
{
    public function index()
    {
        $status       = $this->request->getGet('status');
        $paymentModel = new PaymentModel();

        return view('admin/payments/index', [
            'title'      => 'Kelola Pembayaran | Admin TIKETIN',
            'activeMenu' => 'payments',
            'payments'   => $paymentModel->getAllWithOrders($status),
            'status'     => $status,
        ]);
    }
}
