<?php

namespace App\Services;

use App\Models\AddressModel;
use App\Models\CartModel;
use App\Models\OrderItemModel;
use App\Models\OrderModel;
use App\Models\OrderStatusLogModel;
use App\Models\PaymentModel;
use App\Models\ProductModel;
use App\Models\ShipmentModel;
use CodeIgniter\Database\BaseConnection;
use Config\Database;
use Config\ShopEase;

class OrderService
{
    protected BaseConnection $db;
    protected ShopEase $config;

    public function __construct(?BaseConnection $db = null, ?ShopEase $config = null)
    {
        $this->db     = $db ?? Database::connect();
        $this->config = $config ?? config(ShopEase::class);
    }

    public function calculateItemSubtotal(float $price, int $quantity): float
    {
        if ($price < 0 || $quantity < 1) {
            throw new \InvalidArgumentException('Harga tidak boleh negatif dan kuantitas minimal 1.');
        }

        return round($price * $quantity, 2);
    }

    /**
     * Hitung ulang subtotal dan grand total secara deterministik di sisi backend (BR-005 / AC-09).
     *
     * @param list<array{price: float|int|string, quantity: int|string}> $items
     *
     * @return array{subtotal: float, shipping_cost: float, total: float}
     */
    public function calculateOrderTotals(array $items, float $shippingCost): array
    {
        $subtotal = 0.0;
        foreach ($items as $item) {
            $subtotal += $this->calculateItemSubtotal((float) $item['price'], (int) $item['quantity']);
        }
        $subtotal     = round($subtotal, 2);
        $shippingCost = round(max(0.0, $shippingCost), 2);
        $total        = round($subtotal + $shippingCost, 2);

        return [
            'subtotal'      => $subtotal,
            'shipping_cost' => $shippingCost,
            'total'         => $total,
        ];
    }

    public function canTransitionOrderStatus(string $from, string $to): bool
    {
        if ($from === $to) {
            return true;
        }

        $allowed = $this->config->orderTransitions[$from] ?? [];

        return in_array($to, $allowed, true);
    }

    public function resolveShippingOption(string $serviceCode): ?array
    {
        $options = (new StoreSettingService())->getShippingOptions();

        return $options[$serviceCode] ?? null;
    }

    public function generateOrderNumber(): string
    {
        $prefix = 'SE-' . date('Ymd') . '-';
        $random = strtoupper(bin2hex(random_bytes(3)));

        return $prefix . $random;
    }

    /**
     * Proses checkout keranjang menjadi pesanan dalam 1 database transaction (BR-002..BR-010).
     *
     * @return array{ok: bool, order_id?: int, order_number?: string, error?: string}
     */
    public function createOrderFromCart(
        int $userId,
        int $addressId,
        string $shippingService,
        ?string $notes = null
    ): array {
        $shipping = $this->resolveShippingOption($shippingService);
        if ($shipping === null) {
            return ['ok' => false, 'error' => 'Layanan pengiriman tidak valid.'];
        }

        $address = (new AddressModel())->where('id', $addressId)->where('user_id', $userId)->first();
        if ($address === null) {
            return ['ok' => false, 'error' => 'Alamat pengiriman tidak valid atau bukan milik Anda.'];
        }

        $cartModel = new CartModel();
        $cart      = $cartModel->where('user_id', $userId)->first();
        if ($cart === null) {
            return ['ok' => false, 'error' => 'Keranjang belanja Anda kosong.'];
        }

        $cartItems = $this->db->table('cart_items')
            ->where('cart_id', $cart['id'])
            ->get()
            ->getResultArray();

        if ($cartItems === []) {
            return ['ok' => false, 'error' => 'Keranjang belanja Anda kosong.'];
        }

        $this->db->transBegin();

        try {
            $lockedProducts = [];
            $preparedItems  = [];
            $isMysql        = stripos($this->db->DBDriver, 'MySQL') !== false;

            foreach ($cartItems as $ci) {
                $qty = (int) $ci['quantity'];
                if ($qty < 1) {
                    $this->db->transRollback();

                    return ['ok' => false, 'error' => 'Kuantitas item minimal 1.'];
                }

                $productId = (int) $ci['product_id'];
                if ($isMysql) {
                    $product = $this->db->query(
                        'SELECT p.*, c.is_active AS category_active FROM products p JOIN categories c ON c.id = p.category_id WHERE p.id = ? FOR UPDATE',
                        [$productId]
                    )->getRowArray();
                } else {
                    $product = $this->db->table('products')
                        ->select('products.*, categories.is_active AS category_active')
                        ->join('categories', 'categories.id = products.category_id')
                        ->where('products.id', $productId)
                        ->get()
                        ->getRowArray();
                }

                if ($product === null || $product['status'] !== 'active' || (int) $product['category_active'] !== 1) {
                    $this->db->transRollback();

                    return ['ok' => false, 'error' => 'Produk "' . ($product['name'] ?? '#' . $productId) . '" sudah tidak aktif dan tidak dapat dibeli.'];
                }

                if ($qty > (int) $product['stock']) {
                    $this->db->transRollback();

                    return ['ok' => false, 'error' => 'Stok tidak mencukupi untuk produk "' . $product['name'] . '" (tersisa ' . $product['stock'] . ').'];
                }

                $price        = (float) $product['price'];
                $itemSubtotal = $this->calculateItemSubtotal($price, $qty);

                $lockedProducts[$productId] = $product;
                $preparedItems[]            = [
                    'product_id'   => $productId,
                    'product_name' => $product['name'], // snapshot nama (BR-004)
                    'price'        => $price,           // snapshot harga (BR-004)
                    'quantity'     => $qty,
                    'subtotal'     => $itemSubtotal,
                ];
            }

            $totals      = $this->calculateOrderTotals($preparedItems, (float) $shipping['cost']);
            $now         = date('Y-m-d H:i:s');
            $orderNumber = $this->generateOrderNumber();

            $orderModel = new OrderModel();
            $orderId    = (int) $orderModel->insert([
                'user_id'          => $userId,
                'address_id'       => $addressId,
                'order_number'     => $orderNumber,
                'order_date'       => $now,
                'shipping_service' => $shipping['code'],
                'subtotal'         => $totals['subtotal'],
                'shipping_cost'    => $totals['shipping_cost'],
                'total'            => $totals['total'],
                'order_status'     => 'pending_payment',
                'notes'            => $notes !== null && trim($notes) !== '' ? trim($notes) : null,
            ], true);

            $orderItemModel = new OrderItemModel();
            $stockService   = new StockService($this->db);
            foreach ($preparedItems as $item) {
                $item['order_id'] = $orderId;
                $orderItemModel->insert($item);

                // Pengurangan stok atomik saat pesanan dikonfirmasi (BR-009, BR-010)
                $oldStock = (int) $lockedProducts[$item['product_id']]['stock'];
                $newStock = $oldStock - $item['quantity'];
                $this->db->table('products')
                    ->where('id', $item['product_id'])
                    ->update([
                        'stock'      => $newStock,
                        'updated_at' => $now,
                    ]);

                $stockService->logOrderMovement(
                    (int) $item['product_id'],
                    $orderId,
                    'out',
                    $oldStock,
                    $newStock,
                    $userId,
                    'Pengurangan stok otomatis dari checkout pesanan ' . $orderNumber . '.'
                );
            }

            // Buat catatan pembayaran (terpisah dari status pesanan sesuai BR-008)
            (new PaymentModel())->insert([
                'order_id'       => $orderId,
                'method'         => 'Transfer Bank Manual',
                'amount'         => $totals['total'],
                'payment_status' => 'unpaid',
            ]);

            // Buat catatan pengiriman awal
            (new ShipmentModel())->insert([
                'order_id'        => $orderId,
                'shipment_status' => 'pending',
            ]);

            // Catat log audit perubahan status (BR-012)
            $this->logStatusChange($orderId, 'order', null, 'pending_payment', $userId, 'Pesanan dibuat dari checkout.');

            // Kosongkan keranjang belanja
            $this->db->table('cart_items')->where('cart_id', $cart['id'])->delete();

            if ($this->db->transStatus() === false) {
                $this->db->transRollback();

                return ['ok' => false, 'error' => 'Terjadi kesalahan database saat menyimpan pesanan.'];
            }

            $this->db->transCommit();

            return [
                'ok'           => true,
                'order_id'     => $orderId,
                'order_number' => $orderNumber,
            ];
        } catch (\Throwable $e) {
            $this->db->transRollback();
            log_message('error', 'Checkout error: ' . $e->getMessage());

            return ['ok' => false, 'error' => 'Gagal memproses pesanan. Silakan coba lagi.'];
        }
    }

    /**
     * Customer mengunggah bukti pembayaran manual (FR-014).
     *
     * @return array{ok: bool, error?: string}
     */
    public function submitPaymentProof(int $orderId, int $userId, string $proofFile, string $method): array
    {
        $order = (new OrderModel())->find($orderId);
        if ($order === null || (int) $order['user_id'] !== $userId) {
            return ['ok' => false, 'error' => 'Pesanan tidak ditemukan.'];
        }

        if (! in_array($order['order_status'], ['pending_payment', 'waiting_verification'], true)) {
            return ['ok' => false, 'error' => 'Bukti pembayaran tidak dapat diunggah untuk status pesanan saat ini.'];
        }

        $payment = (new PaymentModel())->where('order_id', $orderId)->first();
        if ($payment === null) {
            return ['ok' => false, 'error' => 'Data pembayaran tidak ditemukan.'];
        }

        if ($payment['payment_status'] === 'verified') {
            return ['ok' => false, 'error' => 'Pembayaran pesanan ini sudah terverifikasi.'];
        }

        $this->db->transBegin();

        try {
            $oldPayStatus   = (string) $payment['payment_status'];
            $oldOrderStatus = (string) $order['order_status'];

            (new PaymentModel())->update($payment['id'], [
                'method'           => trim($method) !== '' ? trim($method) : 'Transfer Bank Manual',
                'proof_file'       => $proofFile,
                'payment_status'   => 'submitted',
                'rejection_reason' => null,
            ]);

            if ($oldOrderStatus !== 'waiting_verification') {
                (new OrderModel())->update($orderId, ['order_status' => 'waiting_verification']);
                $this->logStatusChange($orderId, 'order', $oldOrderStatus, 'waiting_verification', $userId, 'Menunggu verifikasi pembayaran.');
            }

            $this->logStatusChange($orderId, 'payment', $oldPayStatus, 'submitted', $userId, 'Customer mengunggah bukti pembayaran.');

            if ($this->db->transStatus() === false) {
                $this->db->transRollback();

                return ['ok' => false, 'error' => 'Gagal menyimpan bukti pembayaran.'];
            }

            $this->db->transCommit();

            return ['ok' => true];
        } catch (\Throwable $e) {
            $this->db->transRollback();

            return ['ok' => false, 'error' => 'Terjadi kesalahan saat menyimpan bukti pembayaran.'];
        }
    }

    /**
     * Admin memverifikasi atau menolak bukti pembayaran (FR-015, BR-007, AC-11).
     *
     * @return array{ok: bool, error?: string}
     */
    public function verifyPayment(int $orderId, int $adminId, string $decision, ?string $note = null): array
    {
        if (! in_array($decision, ['verified', 'rejected'], true)) {
            return ['ok' => false, 'error' => 'Keputusan verifikasi tidak valid.'];
        }

        $order   = (new OrderModel())->find($orderId);
        $payment = (new PaymentModel())->where('order_id', $orderId)->first();

        if ($order === null || $payment === null) {
            return ['ok' => false, 'error' => 'Data pesanan atau pembayaran tidak ditemukan.'];
        }

        if ($payment['payment_status'] !== 'submitted') {
            return ['ok' => false, 'error' => 'Hanya pembayaran berstatus "Bukti Diunggah" yang dapat diverifikasi atau ditolak.'];
        }

        if (in_array($order['order_status'], ['completed', 'cancelled'], true)) {
            return ['ok' => false, 'error' => 'Status pesanan sudah final dan tidak dapat diubah.'];
        }

        $this->db->transBegin();

        try {
            $now            = date('Y-m-d H:i:s');
            $oldPayStatus   = (string) $payment['payment_status'];
            $oldOrderStatus = (string) $order['order_status'];

            if ($decision === 'verified') {
                (new PaymentModel())->update($payment['id'], [
                    'payment_status'   => 'verified',
                    'rejection_reason' => null,
                    'verified_by'      => $adminId,
                    'verified_at'      => $now,
                ]);
                (new OrderModel())->update($orderId, ['order_status' => 'processing']);

                $this->logStatusChange($orderId, 'payment', $oldPayStatus, 'verified', $adminId, $note ?: 'Pembayaran diverifikasi admin.');
                $this->logStatusChange($orderId, 'order', $oldOrderStatus, 'processing', $adminId, 'Pesanan siap diproses oleh operator/admin.');
            } else {
                $reason = $note !== null && trim($note) !== '' ? trim($note) : 'Bukti pembayaran tidak valid atau nominal tidak sesuai.';
                (new PaymentModel())->update($payment['id'], [
                    'payment_status'   => 'rejected',
                    'rejection_reason' => $reason,
                    'verified_by'      => $adminId,
                    'verified_at'      => $now,
                ]);
                (new OrderModel())->update($orderId, ['order_status' => 'pending_payment']);

                $this->logStatusChange($orderId, 'payment', $oldPayStatus, 'rejected', $adminId, $reason);
                $this->logStatusChange($orderId, 'order', $oldOrderStatus, 'pending_payment', $adminId, 'Dikembalikan ke menunggu pembayaran setelah bukti ditolak.');
            }

            if ($this->db->transStatus() === false) {
                $this->db->transRollback();

                return ['ok' => false, 'error' => 'Gagal memperbarui verifikasi pembayaran.'];
            }

            $this->db->transCommit();

            return ['ok' => true];
        } catch (\Throwable $e) {
            $this->db->transRollback();

            return ['ok' => false, 'error' => 'Terjadi kesalahan saat memverifikasi pembayaran.'];
        }
    }

    /**
     * Admin / Operator memperbarui status pemrosesan dan pengiriman (FR-016, AC-12).
     *
     * @return array{ok: bool, error?: string}
     */
    public function updateFulfillment(
        int $orderId,
        int $actorId,
        string $actorRole,
        string $newOrderStatus,
        ?string $courier = null,
        ?string $trackingNumber = null,
        ?string $shipmentStatus = null,
        ?string $note = null
    ): array {
        $order    = (new OrderModel())->find($orderId);
        $payment  = (new PaymentModel())->where('order_id', $orderId)->first();
        $shipment = (new ShipmentModel())->where('order_id', $orderId)->first();

        if ($order === null || $payment === null) {
            return ['ok' => false, 'error' => 'Pesanan tidak ditemukan.'];
        }

        $oldOrderStatus = (string) $order['order_status'];

        // Operator hanya boleh menangani pemenuhan pesanan yang pembayarannya sudah verified
        if ($actorRole === 'operator' && $payment['payment_status'] !== 'verified') {
            return ['ok' => false, 'error' => 'Operator hanya dapat memproses pesanan yang pembayarannya sudah terverifikasi oleh admin.'];
        }

        if ($actorRole === 'operator' && $newOrderStatus === 'cancelled') {
            return ['ok' => false, 'error' => 'Pembatalan pesanan hanya dapat dilakukan oleh administrator.'];
        }

        if (! $this->canTransitionOrderStatus($oldOrderStatus, $newOrderStatus)) {
            return ['ok' => false, 'error' => "Transisi status dari '{$oldOrderStatus}' ke '{$newOrderStatus}' tidak diizinkan."];
        }

        // Tidak boleh memindahkan ke processing/shipped/completed jika pembayaran belum verified
        if (in_array($newOrderStatus, ['processing', 'shipped', 'completed'], true) && $payment['payment_status'] !== 'verified') {
            return ['ok' => false, 'error' => 'Pesanan belum memiliki pembayaran terverifikasi.'];
        }

        // Jika status shipped, kurir dan nomor resi wajib diisi
        if ($newOrderStatus === 'shipped' && (trim((string) $courier) === '' || trim((string) $trackingNumber) === '')) {
            return ['ok' => false, 'error' => 'Nama kurir dan nomor resi wajib diisi saat status pesanan diubah menjadi Dikirim.'];
        }

        $this->db->transBegin();

        try {
            $now = date('Y-m-d H:i:s');

            if ($newOrderStatus !== $oldOrderStatus) {
                (new OrderModel())->update($orderId, ['order_status' => $newOrderStatus]);
                $this->logStatusChange($orderId, 'order', $oldOrderStatus, $newOrderStatus, $actorId, $note ?: 'Status pesanan diperbarui.');

                // Kembalikan stok jika pesanan dibatalkan sebelum selesai
                if ($newOrderStatus === 'cancelled') {
                    $this->restoreStockForOrder($orderId, $now, $actorId, (string) $order['order_number']);
                }
            }

            if ($shipment !== null) {
                $oldShipStatus = (string) $shipment['shipment_status'];
                $targetShip    = $shipmentStatus ?: $oldShipStatus;

                if ($newOrderStatus === 'shipped' && in_array($targetShip, ['pending', 'packed'], true)) {
                    $targetShip = 'shipped';
                } elseif ($newOrderStatus === 'completed') {
                    $targetShip = 'delivered';
                }

                $shipUpdate = [
                    'courier'         => $courier !== null && trim($courier) !== '' ? trim($courier) : $shipment['courier'],
                    'tracking_number' => $trackingNumber !== null && trim($trackingNumber) !== '' ? trim($trackingNumber) : $shipment['tracking_number'],
                    'shipment_status' => $targetShip,
                    'updated_by'      => $actorId,
                ];

                if ($targetShip === 'shipped' && empty($shipment['shipped_at'])) {
                    $shipUpdate['shipped_at'] = $now;
                }
                if ($targetShip === 'delivered') {
                    if (empty($shipment['shipped_at'])) {
                        $shipUpdate['shipped_at'] = $now;
                    }
                    if (empty($shipment['delivered_at'])) {
                        $shipUpdate['delivered_at'] = $now;
                    }
                }

                (new ShipmentModel())->update($shipment['id'], $shipUpdate);

                if ($targetShip !== $oldShipStatus) {
                    $this->logStatusChange(
                        $orderId,
                        'shipment',
                        $oldShipStatus,
                        $targetShip,
                        $actorId,
                        trim(($shipUpdate['courier'] ?? '') . ' ' . ($shipUpdate['tracking_number'] ?? '')) ?: 'Status pengiriman diperbarui.'
                    );
                }
            }

            if ($this->db->transStatus() === false) {
                $this->db->transRollback();

                return ['ok' => false, 'error' => 'Gagal memperbarui pesanan.'];
            }

            $this->db->transCommit();

            return ['ok' => true];
        } catch (\Throwable $e) {
            $this->db->transRollback();

            return ['ok' => false, 'error' => 'Terjadi kesalahan saat memperbarui status pesanan.'];
        }
    }

    /**
     * Customer mengonfirmasi pesanan diterima (shipped -> completed).
     *
     * @return array{ok: bool, error?: string}
     */
    public function confirmReceivedByCustomer(int $orderId, int $userId): array
    {
        $order    = (new OrderModel())->find($orderId);
        $shipment = (new ShipmentModel())->where('order_id', $orderId)->first();

        if ($order === null || (int) $order['user_id'] !== $userId) {
            return ['ok' => false, 'error' => 'Pesanan tidak ditemukan.'];
        }

        if ($order['order_status'] !== 'shipped') {
            return ['ok' => false, 'error' => 'Hanya pesanan yang sedang dikirim yang dapat dikonfirmasi selesai.'];
        }

        $this->db->transBegin();

        try {
            $now = date('Y-m-d H:i:s');
            (new OrderModel())->update($orderId, ['order_status' => 'completed']);
            $this->logStatusChange($orderId, 'order', 'shipped', 'completed', $userId, 'Customer mengonfirmasi pesanan telah diterima.');

            if ($shipment !== null) {
                (new ShipmentModel())->update($shipment['id'], [
                    'shipment_status' => 'delivered',
                    'delivered_at'    => $now,
                    'updated_by'      => $userId,
                ]);
                $this->logStatusChange($orderId, 'shipment', (string) $shipment['shipment_status'], 'delivered', $userId, 'Paket diterima oleh customer.');
            }

            $this->db->transCommit();

            return ['ok' => true];
        } catch (\Throwable $e) {
            $this->db->transRollback();

            return ['ok' => false, 'error' => 'Gagal mengonfirmasi penerimaan pesanan.'];
        }
    }

    /**
     * Customer membatalkan pesanan yang belum dibayar (pending_payment + unpaid/rejected).
     *
     * @return array{ok: bool, error?: string}
     */
    public function cancelUnpaidByCustomer(int $orderId, int $userId): array
    {
        $order   = (new OrderModel())->find($orderId);
        $payment = (new PaymentModel())->where('order_id', $orderId)->first();

        if ($order === null || (int) $order['user_id'] !== $userId) {
            return ['ok' => false, 'error' => 'Pesanan tidak ditemukan.'];
        }

        if ($order['order_status'] !== 'pending_payment' || ($payment !== null && $payment['payment_status'] === 'verified')) {
            return ['ok' => false, 'error' => 'Pesanan ini tidak dapat dibatalkan oleh customer.'];
        }

        $this->db->transBegin();

        try {
            $now = date('Y-m-d H:i:s');
            (new OrderModel())->update($orderId, ['order_status' => 'cancelled']);
            $this->restoreStockForOrder($orderId, $now, $userId, (string) $order['order_number']);
            $this->logStatusChange($orderId, 'order', 'pending_payment', 'cancelled', $userId, 'Pesanan dibatalkan oleh customer sebelum pembayaran.');

            $this->db->transCommit();

            return ['ok' => true];
        } catch (\Throwable $e) {
            $this->db->transRollback();

            return ['ok' => false, 'error' => 'Gagal membatalkan pesanan.'];
        }
    }

    private function restoreStockForOrder(int $orderId, string $now, ?int $actorId = null, ?string $orderNumber = null): void
    {
        $items        = $this->db->table('order_items')->where('order_id', $orderId)->get()->getResultArray();
        $stockService = new StockService($this->db);

        foreach ($items as $item) {
            $product = $this->db->table('products')->where('id', $item['product_id'])->get()->getRowArray();
            if ($product !== null) {
                $oldStock = (int) $product['stock'];
                $newStock = $oldStock + (int) $item['quantity'];
                $this->db->table('products')
                    ->where('id', $item['product_id'])
                    ->update([
                        'stock'      => $newStock,
                        'updated_at' => $now,
                    ]);

                $stockService->logOrderMovement(
                    (int) $item['product_id'],
                    $orderId,
                    'return',
                    $oldStock,
                    $newStock,
                    $actorId,
                    'Pengembalian stok otomatis dari pembatalan pesanan ' . ($orderNumber ?: ('#' . $orderId)) . '.'
                );
            }
        }
    }

    private function logStatusChange(
        int $orderId,
        string $entityType,
        ?string $fromStatus,
        string $toStatus,
        ?int $actorId,
        ?string $note = null
    ): void {
        (new OrderStatusLogModel())->insert([
            'order_id'    => $orderId,
            'entity_type' => $entityType,
            'from_status' => $fromStatus,
            'to_status'   => $toStatus,
            'changed_by'  => $actorId,
            'note'        => $note,
            'created_at'  => date('Y-m-d H:i:s'),
        ]);
    }
}
