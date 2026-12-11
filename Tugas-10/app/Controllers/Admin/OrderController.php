<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrderModel;
use App\Services\OrderService;
use App\Services\StoreSettingService;
use Config\ShopEase;

class OrderController extends BaseController
{
    public function index()
    {
        $search        = trim((string) $this->request->getGet('q'));
        $orderStatus   = (string) $this->request->getGet('order_status');
        $paymentStatus = (string) $this->request->getGet('payment_status');

        $model = new OrderModel();
        $model->scopeWithSummary();

        if ($search !== '') {
            $model->groupStart()
                ->like('orders.order_number', $search)
                ->orLike('users.name', $search)
                ->orLike('users.email', $search)
                ->groupEnd();
        }

        if ($orderStatus !== '') {
            $model->where('orders.order_status', $orderStatus);
        }

        if ($paymentStatus !== '') {
            $model->where('payments.payment_status', $paymentStatus);
        }

        $orders = $model->orderBy('orders.id', 'DESC')->paginate(12, 'orders');

        return view('admin/orders/index', [
            'title'   => 'Manajemen Pesanan',
            'orders'  => $orders,
            'pager'   => $model->pager,
            'filters' => [
                'q'              => $search,
                'order_status'   => $orderStatus,
                'payment_status' => $paymentStatus,
            ],
        ]);
    }

    public function show(int $id)
    {
        $order = (new OrderModel())->findDetailed($id);
        if ($order === null) {
            return redirect()->to('/admin/orders')->with('error', 'Pesanan tidak ditemukan.');
        }

        $shopConfig = config(ShopEase::class);

        return view('admin/orders/show', [
            'title'          => 'Detail Pesanan ' . $order['order_number'],
            'order'          => $order,
            'couriers'       => $shopConfig->couriers,
            'allowedNext'    => $shopConfig->orderTransitions[$order['order_status']] ?? [],
        ]);
    }

    public function invoice(int $id)
    {
        $order = (new OrderModel())->findDetailed($id);
        if ($order === null) {
            return redirect()->to('/admin/orders')->with('error', 'Pesanan tidak ditemukan.');
        }

        return view('frontend/orders/invoice', [
            'title'   => 'Invoice ' . $order['order_number'],
            'order'   => $order,
            'store'   => (new StoreSettingService())->all(),
            'backUrl' => base_url('/admin/orders/' . $id),
        ]);
    }

    public function verifyPayment(int $id)
    {
        // Route juga sudah dilindungi role:admin (BR-007)
        if ((string) session()->get('user_role') !== 'admin') {
            return $this->response->setStatusCode(403)->setBody(view('errors/html/error_403', [
                'message' => 'Hanya administrator yang berwenang memverifikasi pembayaran.',
            ]));
        }

        $decision = (string) $this->request->getPost('decision');
        $note     = (string) $this->request->getPost('note');
        $adminId  = (int) session()->get('user_id');

        $result = (new OrderService())->verifyPayment($id, $adminId, $decision, $note);

        if (! $result['ok']) {
            return redirect()->to('/admin/orders/' . $id)->with('error', $result['error']);
        }

        $msg = $decision === 'verified'
            ? 'Bukti pembayaran disetujui. Status pesanan berubah menjadi Diproses.'
            : 'Bukti pembayaran ditolak. Customer diminta mengunggah ulang bukti yang valid.';

        return redirect()->to('/admin/orders/' . $id)->with('success', $msg);
    }

    public function updateFulfillment(int $id)
    {
        $actorId        = (int) session()->get('user_id');
        $actorRole      = (string) session()->get('user_role');
        $orderStatus    = (string) $this->request->getPost('order_status');
        $courier        = (string) $this->request->getPost('courier');
        $trackingNumber = (string) $this->request->getPost('tracking_number');
        $shipmentStatus = (string) $this->request->getPost('shipment_status');
        $note           = (string) $this->request->getPost('note');

        $result = (new OrderService())->updateFulfillment(
            $id,
            $actorId,
            $actorRole,
            $orderStatus,
            $courier,
            $trackingNumber,
            $shipmentStatus,
            $note
        );

        if (! $result['ok']) {
            return redirect()->to('/admin/orders/' . $id)->withInput()->with('error', $result['error']);
        }

        return redirect()->to('/admin/orders/' . $id)->with('success', 'Status pemrosesan dan pengiriman pesanan berhasil diperbarui.');
    }
}
