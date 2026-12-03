<?php

namespace App\Controllers\Customer;

use App\Controllers\BaseController;
use App\Models\MenuModel;
use App\Models\OrderItemModel;
use App\Models\OrderModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class OrderController extends BaseController
{
    public function index(): string
    {
        $userId     = (int) session()->get('user_id');
        $status     = $this->request->getGet('status');
        $orderModel = new OrderModel();

        $orders = $orderModel->getOrdersWithCustomer($userId, $status ?: null, 8);

        return view('customer/orders/index', [
            'title'          => 'Riwayat Pesanan Saya - Kopi Nusantara',
            'orders'         => $orders,
            'pager'          => $orderModel->pager,
            'selectedStatus' => $status,
        ]);
    }

    public function detail(int $id): string
    {
        $orderModel = new OrderModel();
        $order      = $orderModel->getOrderWithItems($id);

        if (! $order || (int) $order['user_id'] !== (int) session()->get('user_id')) {
            throw PageNotFoundException::forPageNotFound('Pesanan tidak ditemukan.');
        }

        return view('customer/orders/detail', [
            'title' => 'Detail Pesanan ' . $order['order_code'],
            'order' => $order,
        ]);
    }

    public function checkout()
    {
        $cart = session()->get('cart') ?? [];
        if (empty($cart)) {
            return redirect()->to('/keranjang')->with('error', 'Keranjang belanja Anda masih kosong.');
        }

        $rules = [
            'order_type' => 'required|in_list[dine_in,takeaway,delivery]',
            'notes'      => 'permit_empty|max_length[500]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->to('/keranjang')->withInput()->with('errors', $this->validator->getErrors());
        }

        $menuModel      = new MenuModel();
        $orderModel     = new OrderModel();
        $orderItemModel = new OrderItemModel();
        $db             = \Config\Database::connect();

        $validatedItems = [];
        $totalAmount    = 0;

        foreach ($cart as $menuId => $item) {
            $menu = $menuModel->find((int) $menuId);
            $qty  = (int) ($item['quantity'] ?? 0);

            if (! $menu || (int) $menu['is_available'] !== 1) {
                return redirect()->to('/keranjang')->with('error', 'Menu ' . ($item['name'] ?? '') . ' sudah tidak tersedia.');
            }

            if ($qty <= 0 || $qty > (int) $menu['stock']) {
                return redirect()->to('/keranjang')->with('error', 'Stok tidak mencukupi untuk ' . $menu['name'] . ' (sisa ' . $menu['stock'] . ').');
            }

            $price    = (int) $menu['price'];
            $subtotal = $price * $qty;

            $validatedItems[] = [
                'menu'     => $menu,
                'quantity' => $qty,
                'price'    => $price,
                'subtotal' => $subtotal,
            ];
            $totalAmount += $subtotal;
        }

        $orderCode = 'KN-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));

        $db->transStart();

        $orderId = $orderModel->insert([
            'order_code'   => $orderCode,
            'user_id'      => (int) session()->get('user_id'),
            'total_amount' => $totalAmount,
            'status'       => 'pending',
            'order_type'   => (string) $this->request->getPost('order_type'),
            'notes'        => trim((string) $this->request->getPost('notes')) ?: null,
        ]);

        foreach ($validatedItems as $vi) {
            $orderItemModel->insert([
                'order_id' => $orderId,
                'menu_id'  => (int) $vi['menu']['id'],
                'quantity' => $vi['quantity'],
                'price'    => $vi['price'],
                'subtotal' => $vi['subtotal'],
            ]);

            $newStock = max(0, (int) $vi['menu']['stock'] - $vi['quantity']);
            $menuModel->update((int) $vi['menu']['id'], [
                'stock'        => $newStock,
                'is_available' => $newStock > 0 ? (int) $vi['menu']['is_available'] : 0,
            ]);
        }

        $db->transComplete();

        if (! $db->transStatus()) {
            return redirect()->to('/keranjang')->with('error', 'Gagal memproses pesanan. Silakan coba lagi.');
        }

        session()->remove('cart');

        return redirect()->to('/customer/orders/detail/' . $orderId)
            ->with('success', 'Pesanan ' . $orderCode . ' berhasil dibuat! Barista kami segera memprosesnya.');
    }
}
