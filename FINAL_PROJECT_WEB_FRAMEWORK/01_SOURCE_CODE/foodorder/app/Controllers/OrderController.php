<?php

namespace App\Controllers;

use App\Libraries\MidtransService;
use App\Models\CartModel;
use App\Models\MenuModel;
use App\Models\OrderItemModel;
use App\Models\OrderModel;
use App\Models\ReviewModel;
use App\Models\UserModel;
use App\Models\VoucherModel;

class OrderController extends BaseController
{
    public const DELIVERY_FEE         = 10000.0;
    public const FREE_DELIVERY_MIN    = 100000.0;

    private function calculateShipping(string $tipePesanan, float $subtotal): float
    {
        if ($tipePesanan !== 'delivery') {
            return 0.0;
        }
        return $subtotal >= self::FREE_DELIVERY_MIN ? 0.0 : self::DELIVERY_FEE;
    }

    public function checkout()
    {
        $userId    = (int) session()->get('user_id');
        $cartModel = new CartModel();
        $items     = $cartModel->getUserCartItems($userId);

        if (empty($items)) {
            return redirect()->to('/cart')->with('error', 'Keranjang belanja masih kosong. Pilih menu terlebih dahulu.');
        }

        $subtotal = 0.0;
        foreach ($items as $item) {
            $subtotal += (float) $item['subtotal'];
        }

        $userModel    = new UserModel();
        $voucherModel = new VoucherModel();
        $user         = $userModel->find($userId);

        return view('front/checkout', [
            'title'           => 'Checkout Pesanan - ManganRek (FOODORDER)',
            'items'           => $items,
            'subtotal'        => $subtotal,
            'total'           => $subtotal,
            'deliveryFee'     => self::DELIVERY_FEE,
            'freeDeliveryMin' => self::FREE_DELIVERY_MIN,
            'vouchers'        => $voucherModel->getActiveVouchers(),
            'user'            => $user,
            'defaultType'     => session()->get('selected_order_type') ?: 'dine_in',
            'defaultTable'    => session()->get('selected_table') ?: 'Meja 01',
        ]);
    }

    public function checkVoucher()
    {
        $userId      = (int) session()->get('user_id');
        $code        = (string) $this->request->getPost('voucher_code');
        $tipePesanan = (string) ($this->request->getPost('tipe_pesanan') ?: 'dine_in');

        $summary  = (new CartModel())->getUserSummary($userId);
        $subtotal = (float) $summary['total'];
        $ongkir   = $this->calculateShipping($tipePesanan, $subtotal);
        $eval     = (new VoucherModel())->evaluate($code, $subtotal, $ongkir);

        $grandTotal = max(0.0, $subtotal + $ongkir - $eval['discount']);

        return $this->response->setJSON([
            'ok'         => $eval['valid'],
            'message'    => $eval['message'],
            'code'       => $eval['valid'] ? strtoupper(trim($code)) : null,
            'subtotal'   => $subtotal,
            'ongkir'     => $ongkir,
            'discount'   => $eval['discount'],
            'grandTotal' => $grandTotal,
            'csrfHash'   => csrf_hash(),
        ]);
    }

    public function placeOrder()
    {
        $userId    = (int) session()->get('user_id');
        $cartModel = new CartModel();
        $items     = $cartModel->getUserCartItems($userId);

        if (empty($items)) {
            return redirect()->to('/cart')->with('error', 'Keranjang Anda kosong.');
        }

        $tipePesanan = (string) $this->request->getPost('tipe_pesanan');

        $rules = [
            'tipe_pesanan' => [
                'rules'  => 'required|in_list[dine_in,take_away,delivery]',
                'errors' => ['required' => 'Tipe pesanan wajib dipilih.'],
            ],
            'metode_pembayaran' => [
                'rules'  => 'required|in_list[tunai,transfer,qris,ewallet]',
                'errors' => ['required' => 'Metode pembayaran wajib dipilih.'],
            ],
            'catatan' => 'permit_empty|max_length[500]',
        ];

        if ($tipePesanan === 'dine_in') {
            $rules['nomor_meja'] = [
                'rules'  => 'required|max_length[20]',
                'errors' => ['required' => 'Nomor meja wajib diisi untuk Dine In.'],
            ];
        }

        if ($tipePesanan === 'delivery') {
            $rules['alamat_pengiriman'] = [
                'rules'  => 'required|min_length[10]|max_length[500]',
                'errors' => [
                    'required'   => 'Alamat pengiriman wajib diisi untuk Delivery.',
                    'min_length' => 'Alamat pengiriman minimal 10 karakter.',
                ],
            ];
        }

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $db             = \Config\Database::connect();
        $menuModel      = new MenuModel();
        $orderModel     = new OrderModel();
        $orderItemModel = new OrderItemModel();
        $voucherModel   = new VoucherModel();

        // Validasi ketersediaan & stok sebelum transaksi
        $subtotal = 0.0;
        $totalQty = 0;
        foreach ($items as $item) {
            if ((int) $item['is_tersedia'] !== 1) {
                return redirect()->to('/cart')->with('error', 'Menu "' . $item['nama_menu'] . '" sudah tidak tersedia.');
            }
            if ((int) $item['qty'] > (int) $item['stok']) {
                return redirect()->to('/cart')->with('error', 'Stok "' . $item['nama_menu'] . '" tidak mencukupi (tersisa ' . $item['stok'] . ').');
            }
            $subtotal += (float) $item['subtotal'];
            $totalQty += (int) $item['qty'];
        }

        $ongkir      = $this->calculateShipping($tipePesanan, $subtotal);
        $voucherCode = strtoupper(trim((string) $this->request->getPost('voucher_code')));
        $diskon      = 0.0;
        $appliedCode = null;

        if ($voucherCode !== '') {
            $eval = $voucherModel->evaluate($voucherCode, $subtotal, $ongkir);
            if (! $eval['valid']) {
                return redirect()->back()->withInput()->with('error', $eval['message']);
            }
            $diskon      = $eval['discount'];
            $appliedCode = $voucherCode;
        }

        $totalHarga    = max(0.0, $subtotal + $ongkir - $diskon);
        $estimasiMenit = ($tipePesanan === 'delivery' ? 25 : 12) + min(20, $totalQty * 3);

        $db->transStart();

        $kodePesanan = $orderModel->generateOrderCode();
        $orderId     = $orderModel->insert([
            'kode_pesanan'      => $kodePesanan,
            'user_id'           => $userId,
            'handled_by'        => null,
            'tipe_pesanan'      => $tipePesanan,
            'nomor_meja'        => $tipePesanan === 'dine_in' ? trim((string) $this->request->getPost('nomor_meja')) : null,
            'alamat_pengiriman' => $tipePesanan === 'delivery' ? trim((string) $this->request->getPost('alamat_pengiriman')) : null,
            'metode_pembayaran' => (string) $this->request->getPost('metode_pembayaran'),
            'status_pembayaran' => 'belum_bayar',
            'status_pesanan'    => 'menunggu',
            'total_harga'       => $totalHarga,
            'ongkir'            => $ongkir,
            'voucher_code'      => $appliedCode,
            'diskon'            => $diskon,
            'estimasi_menit'    => $estimasiMenit,
            'catatan'           => trim((string) $this->request->getPost('catatan')) ?: null,
        ]);

        $now = date('Y-m-d H:i:s');
        foreach ($items as $item) {
            $orderItemModel->insert([
                'order_id'           => $orderId,
                'menu_id'            => (int) $item['menu_id'],
                'nama_menu_snapshot' => $item['nama_menu'],
                'varian'             => $item['varian'] ?? null,
                'addons'             => $item['addons'] ?? null,
                'harga_satuan'       => (float) $item['harga_unit'],
                'qty'                => (int) $item['qty'],
                'subtotal'           => (float) $item['subtotal'],
                'catatan'            => $item['catatan'],
                'created_at'         => $now,
            ]);

            $menuModel->update((int) $item['menu_id'], [
                'stok' => max(0, (int) $item['stok'] - (int) $item['qty']),
            ]);
        }

        $cartModel->where('user_id', $userId)->delete();

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan saat memproses pesanan. Silakan coba lagi.');
        }

        $redirect = redirect()->to('/orders/' . $orderId);
        $metode   = (string) $this->request->getPost('metode_pembayaran');

        if (MidtransService::isOnlineMethod($metode)) {
            $midtrans = new MidtransService();
            if ($midtrans->isConfigured() && ENVIRONMENT !== 'testing') {
                try {
                    $orderRow        = $orderModel->find($orderId);
                    $orderItems      = $orderItemModel->getByOrderId($orderId);
                    $customer        = (new UserModel())->find($userId) ?: [];
                    $midtransOrderId = MidtransService::generateMidtransOrderId($kodePesanan, false);
                    $payload         = $midtrans->buildOrderPayload($orderRow, $orderItems, $customer, $midtransOrderId);
                    $snap            = $midtrans->createSnapTransaction($payload, $metode);

                    if ($snap['ok']) {
                        $orderModel->update($orderId, [
                            'midtrans_order_id'     => $midtransOrderId,
                            'snap_token'            => $snap['token'],
                            'payment_url'           => $snap['redirect_url'],
                            'payment_status_detail' => 'pending',
                        ]);
                    }
                } catch (\Throwable $e) {
                    log_message('error', 'Auto-create Midtrans Snap on placeOrder failed: {msg}', ['msg' => $e->getMessage()]);
                }
            }

            return $redirect
                ->with('auto_pay_order', true)
                ->with('success', 'Pesanan ' . $kodePesanan . ' berhasil dibuat! Silakan selesaikan pembayaran ' . payment_method_label($metode) . ' di bawah ini.');
        }

        return $redirect
            ->with('success', 'Pesanan ' . $kodePesanan . ' berhasil dibuat! Pantau estimasi dan status pesanan Anda.');
    }

    public function history(): string
    {
        $userId     = (int) session()->get('user_id');
        $status     = $this->request->getGet('status');
        $orderModel = new OrderModel();

        $builder = $orderModel->where('user_id', $userId);
        if ($status && in_array($status, ['menunggu', 'diproses', 'siap', 'selesai', 'dibatalkan'], true)) {
            $builder->where('status_pesanan', $status);
        }

        $orders = $builder->orderBy('created_at', 'DESC')->findAll();

        return view('front/orders', [
            'title'        => 'Pesanan Saya - ManganRek (FOODORDER)',
            'orders'       => $orders,
            'activeStatus' => $status,
        ]);
    }

    public function show(int $id)
    {
        $userId     = (int) session()->get('user_id');
        $orderModel = new OrderModel();
        $order      = $orderModel->findDetail($id);

        if (! $order || (int) $order['user_id'] !== $userId) {
            return redirect()->to('/orders')->with('error', 'Pesanan tidak ditemukan.');
        }

        $orderItemModel = new OrderItemModel();
        $items          = $orderItemModel->getByOrderId($id);

        // Cek ulasan yang sudah pernah ditulis user untuk pesanan ini
        $reviewedMenuIds = [];
        if ($order['status_pesanan'] === 'selesai') {
            $revRows = (new ReviewModel())
                ->select('menu_id')
                ->where('user_id', $userId)
                ->where('order_id', $id)
                ->findAll();
            $reviewedMenuIds = array_map(static fn ($r) => (int) $r['menu_id'], $revRows);
        }

        $midtrans = new MidtransService();

        return view('front/order_detail', [
            'title'              => 'Detail Pesanan ' . $order['kode_pesanan'] . ' - ManganRek (FOODORDER)',
            'order'              => $order,
            'items'              => $items,
            'reviewedMenuIds'    => $reviewedMenuIds,
            'midtransConfigured' => $midtrans->isConfigured(),
            'paymentDemoMode'    => $midtrans->getConfig()->isDemoMode(),
            'midtransClientKey'  => $midtrans->getConfig()->clientKey,
            'midtransSnapJsUrl'  => $midtrans->getConfig()->getSnapJsUrl(),
            'midtransSandbox'    => ! $midtrans->getConfig()->isProduction,
            'autoPay'            => (bool) session()->getFlashdata('auto_pay_order'),
        ]);
    }

    public function cancel(int $id)
    {
        $userId     = (int) session()->get('user_id');
        $orderModel = new OrderModel();
        $order      = $orderModel->where('id', $id)->where('user_id', $userId)->first();

        if (! $order) {
            return redirect()->to('/orders')->with('error', 'Pesanan tidak ditemukan.');
        }

        if ($order['status_pesanan'] !== 'menunggu') {
            return redirect()->to('/orders/' . $id)->with('error', 'Pesanan yang sudah diproses tidak dapat dibatalkan.');
        }

        $db             = \Config\Database::connect();
        $orderItemModel = new OrderItemModel();
        $menuModel      = new MenuModel();

        $db->transStart();
        $orderModel->update($id, ['status_pesanan' => 'dibatalkan']);

        $items = $orderItemModel->where('order_id', $id)->findAll();
        foreach ($items as $item) {
            $menu = $menuModel->find((int) $item['menu_id']);
            if ($menu) {
                $menuModel->update((int) $menu['id'], [
                    'stok' => (int) $menu['stok'] + (int) $item['qty'],
                ]);
            }
        }
        $db->transComplete();

        return redirect()->to('/orders/' . $id)->with('success', 'Pesanan berhasil dibatalkan dan stok menu telah dikembalikan.');
    }

    /**
     * Pesan Lagi (1-klik menyalin item pesanan lama ke keranjang belanja).
     */
    public function reorder(int $id)
    {
        $userId     = (int) session()->get('user_id');
        $orderModel = new OrderModel();
        $order      = $orderModel->where('id', $id)->where('user_id', $userId)->first();

        if (! $order) {
            return redirect()->to('/orders')->with('error', 'Pesanan tidak ditemukan.');
        }

        $items     = (new OrderItemModel())->where('order_id', $id)->findAll();
        $menuModel = new MenuModel();
        $cartModel = new CartModel();

        $added   = 0;
        $skipped = 0;

        foreach ($items as $item) {
            $menu = $menuModel->find((int) $item['menu_id']);
            if (! $menu || (int) $menu['is_tersedia'] !== 1 || (int) $menu['stok'] < 1) {
                $skipped++;
                continue;
            }

            $qtyToAdd = min((int) $item['qty'], (int) $menu['stok']);
            $existing = $cartModel->where('user_id', $userId)->where('menu_id', (int) $menu['id'])->first();

            if ($existing) {
                $newQty = min((int) $menu['stok'], (int) $existing['qty'] + $qtyToAdd);
                $cartModel->update($existing['id'], [
                    'qty'     => $newQty,
                    'varian'  => $item['varian'] ?? $existing['varian'],
                    'addons'  => $item['addons'] ?? $existing['addons'],
                    'catatan' => $item['catatan'] ?? $existing['catatan'],
                ]);
            } else {
                $extra = max(0.0, (float) $item['harga_satuan'] - (float) $menu['harga']);
                $cartModel->insert([
                    'user_id'        => $userId,
                    'menu_id'        => (int) $menu['id'],
                    'qty'            => $qtyToAdd,
                    'varian'         => $item['varian'] ?? null,
                    'addons'         => $item['addons'] ?? null,
                    'harga_tambahan' => $extra,
                    'catatan'        => $item['catatan'] ?? null,
                ]);
            }
            $added++;
        }

        if ($added === 0) {
            return redirect()->to('/orders')->with('error', 'Semua menu pada pesanan ini sedang habis atau tidak tersedia.');
        }

        $msg = $added . ' menu dari pesanan ' . $order['kode_pesanan'] . ' dimasukkan ke keranjang.';
        if ($skipped > 0) {
            $msg .= ' (' . $skipped . ' menu dilewati karena stok habis.)';
        }

        return redirect()->to('/cart')->with('success', $msg);
    }
}
