<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrderModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class OrderController extends BaseController
{
    public function index(): string
    {
        $status     = $this->request->getGet('status');
        $orderModel = new OrderModel();

        $orders = $orderModel->getOrdersWithCustomer(null, $status ?: null, 8);

        return view('admin/orders/index', [
            'title'          => 'Kelola Pesanan - Kopi Nusantara',
            'orders'         => $orders,
            'pager'          => $orderModel->pager,
            'selectedStatus' => $status,
        ]);
    }

    public function detail(int $id): string
    {
        $orderModel = new OrderModel();
        $order      = $orderModel->getOrderWithItems($id);

        if (! $order) {
            throw PageNotFoundException::forPageNotFound('Pesanan tidak ditemukan.');
        }

        return view('admin/orders/detail', [
            'title' => 'Detail Pesanan ' . $order['order_code'],
            'order' => $order,
        ]);
    }

    public function updateStatus(int $id)
    {
        $orderModel = new OrderModel();
        $order      = $orderModel->find($id);

        if (! $order) {
            return redirect()->to('/admin/orders')->with('error', 'Pesanan tidak ditemukan.');
        }

        $rules = [
            'status' => 'required|in_list[pending,processing,completed,cancelled]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->with('error', 'Status pesanan tidak valid.');
        }

        $newStatus = (string) $this->request->getPost('status');
        $orderModel->update($id, ['status' => $newStatus]);

        return redirect()->to('/admin/orders/detail/' . $id)
            ->with('success', 'Status pesanan ' . $order['order_code'] . ' diperbarui menjadi "' . $newStatus . '".');
    }

    public function delete(int $id)
    {
        $orderModel = new OrderModel();
        $order      = $orderModel->find($id);

        if (! $order) {
            return redirect()->to('/admin/orders')->with('error', 'Pesanan tidak ditemukan.');
        }

        $orderModel->delete($id);

        return redirect()->to('/admin/orders')->with('success', 'Pesanan ' . $order['order_code'] . ' berhasil dihapus.');
    }
}
