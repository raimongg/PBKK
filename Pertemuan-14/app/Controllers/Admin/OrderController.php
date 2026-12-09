<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\OrderService;
use App\Models\OrderModel;

class OrderController extends BaseController
{
    public function index()
    {
        $status     = $this->request->getGet('status');
        $q          = $this->request->getGet('q');
        $orderModel = new OrderModel();

        return view('admin/orders/index', [
            'title'      => 'Kelola Transaksi & Refund | Admin TIKETIN',
            'activeMenu' => 'orders',
            'orders'     => $orderModel->getAllForAdmin($status, $q),
            'status'     => $status,
            'q'          => $q,
        ]);
    }

    public function show(int $id)
    {
        $orderModel = new OrderModel();
        $order      = $orderModel->getOrderWithDetails($id);

        if (! $order) {
            return redirect()->to('/admin/transaksi')->with('error', 'Transaksi tidak ditemukan.');
        }

        return view('admin/orders/show', [
            'title'      => 'Detail Transaksi ' . $order['order_code'] . ' | Admin TIKETIN',
            'activeMenu' => 'orders',
            'order'      => $order,
        ]);
    }

    public function approve(int $id)
    {
        $service = new OrderService();
        $note    = trim((string) $this->request->getPost('admin_note')) ?: 'Diverifikasi oleh Admin TIKETIN';
        $ok      = $service->approveOrderAndGenerateEtickets($id, (int) session()->get('user_id'), $note);

        if (! $ok) {
            return redirect()->back()->with('error', 'Transaksi tidak dapat diverifikasi.');
        }

        return redirect()->back()->with('success', 'Pembayaran berhasil diverifikasi! E-Ticket & Email Notifikasi otomatis diterbitkan.');
    }

    public function reject(int $id)
    {
        $service = new OrderService();
        $reason  = trim((string) $this->request->getPost('reason')) ?: 'Pembayaran ditolak oleh Admin';
        $ok      = $service->cancelOrderAndRestoreQuota($id, (int) session()->get('user_id'), $reason);

        if (! $ok) {
            return redirect()->back()->with('error', 'Transaksi tidak dapat dibatalkan.');
        }

        return redirect()->back()->with('success', 'Transaksi ditolak/dibatalkan dan kuota tiket telah dikembalikan.');
    }

    public function refund(int $id)
    {
        $service = new OrderService();
        $reason  = trim((string) $this->request->getPost('refund_reason')) ?: 'Permintaan refund disetujui Admin';
        $ok      = $service->refundOrder($id, (int) session()->get('user_id'), $reason);

        if (! $ok) {
            return redirect()->back()->with('error', 'Refund gagal: pastikan transaksi berstatus Lunas dan belum ada E-Ticket yang sudah Check-In.');
        }

        return redirect()->back()->with('success', 'Refund berhasil diproses! Dana dicatat dikembalikan, E-Ticket dinonaktifkan, kuota dipulihkan, dan email notifikasi terkirim.');
    }
}
