<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\MenuModel;
use App\Models\OrderItemModel;
use App\Models\OrderModel;

class OrderController extends BaseController
{
    public function index(): string
    {
        $orderModel = new OrderModel();

        $filters = [
            'status_pesanan'    => $this->request->getGet('status'),
            'status_pembayaran' => $this->request->getGet('payment'),
            'keyword'           => $this->request->getGet('q'),
        ];

        return view('admin/orders/index', [
            'title'   => 'Kelola Pesanan - ManganRek (FOODORDER)',
            'orders'  => $orderModel->getWithRelations($filters),
            'filters' => $filters,
        ]);
    }

    public function show(int $id)
    {
        $orderModel = new OrderModel();
        $order      = $orderModel->findDetail($id);

        if (! $order) {
            return redirect()->to('/admin/orders')->with('error', 'Pesanan tidak ditemukan.');
        }

        $orderItemModel = new OrderItemModel();
        $items          = $orderItemModel->getByOrderId($id);

        return view('admin/orders/show', [
            'title' => 'Detail Pesanan ' . $order['kode_pesanan'] . ' - ManganRek (FOODORDER)',
            'order' => $order,
            'items' => $items,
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
            'status_pesanan'    => 'required|in_list[menunggu,diproses,siap,selesai,dibatalkan]',
            'status_pembayaran' => 'required|in_list[belum_bayar,lunas]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->with('error', 'Status pesanan atau pembayaran tidak valid.');
        }

        $newStatus  = (string) $this->request->getPost('status_pesanan');
        $newPayment = (string) $this->request->getPost('status_pembayaran');
        $oldStatus  = $order['status_pesanan'];

        $db             = \Config\Database::connect();
        $orderItemModel = new OrderItemModel();
        $menuModel      = new MenuModel();

        $db->transStart();

        // Jika dibatalkan dari status aktif, kembalikan stok menu
        if ($oldStatus !== 'dibatalkan' && $newStatus === 'dibatalkan') {
            $items = $orderItemModel->where('order_id', $id)->findAll();
            foreach ($items as $item) {
                $menu = $menuModel->find((int) $item['menu_id']);
                if ($menu) {
                    $menuModel->update((int) $menu['id'], [
                        'stok' => (int) $menu['stok'] + (int) $item['qty'],
                    ]);
                }
            }
        }

        $orderModel->update($id, [
            'status_pesanan'    => $newStatus,
            'status_pembayaran' => $newPayment,
            'handled_by'        => (int) session()->get('user_id'),
        ]);

        $db->transComplete();

        return redirect()->to('/admin/orders/' . $id)
            ->with('success', 'Status pesanan ' . $order['kode_pesanan'] . ' berhasil diperbarui.');
    }

    public function receipt(int $id)
    {
        $orderModel = new OrderModel();
        $order      = $orderModel->findDetail($id);

        if (! $order) {
            return redirect()->to('/admin/orders')->with('error', 'Pesanan tidak ditemukan.');
        }

        $orderItemModel = new OrderItemModel();
        $items          = $orderItemModel->getByOrderId($id);

        return view('admin/orders/receipt', [
            'title' => 'Struk ' . $order['kode_pesanan'] . ' - ManganRek (FOODORDER)',
            'order' => $order,
            'items' => $items,
        ]);
    }
}
