<?php

namespace App\Controllers;

use App\Libraries\MidtransService;
use App\Models\OrderItemModel;
use App\Models\OrderModel;
use App\Models\ReservationModel;
use App\Models\UserModel;

class PaymentController extends BaseController
{
    private MidtransService $midtrans;

    public function __construct(?MidtransService $midtrans = null)
    {
        $this->midtrans = $midtrans ?? new MidtransService();
    }

    /**
     * Buat atau ambil Snap Token Midtrans untuk pesanan customer (QRIS / Transfer Bank / E-Wallet)
     * atau ganti metode pembayaran (termasuk ke Tunai).
     */
    public function orderToken(int $orderId)
    {
        $userId     = (int) session()->get('user_id');
        $orderModel = new OrderModel();
        $order      = $orderModel->where('id', $orderId)->where('user_id', $userId)->first();

        if (! $order) {
            return $this->jsonResponse(['ok' => false, 'message' => 'Pesanan tidak ditemukan.'], 404);
        }

        if ($order['status_pesanan'] === 'dibatalkan') {
            return $this->jsonResponse(['ok' => false, 'message' => 'Pesanan yang dibatalkan tidak dapat dibayar.'], 422);
        }

        if ($order['status_pembayaran'] === 'lunas') {
            return $this->jsonResponse(['ok' => true, 'paid' => true, 'message' => 'Pesanan ini sudah lunas.']);
        }

        $requestedMethod = strtolower(trim((string) $this->request->getPost('metode_pembayaran')));
        $methodChanged   = false;

        if ($requestedMethod !== '' && in_array($requestedMethod, ['qris', 'transfer', 'ewallet', 'tunai'], true)) {
            if ($requestedMethod !== $order['metode_pembayaran']) {
                $methodChanged = true;
                $order['metode_pembayaran'] = $requestedMethod;

                if ($requestedMethod === 'tunai') {
                    $orderModel->update($orderId, [
                        'metode_pembayaran'     => 'tunai',
                        'snap_token'            => null,
                        'payment_url'           => null,
                        'payment_status_detail' => null,
                    ]);

                    return $this->jsonResponse([
                        'ok'      => true,
                        'isCash'  => true,
                        'method'  => 'tunai',
                        'message' => 'Metode pembayaran berhasil diubah ke Tunai. Silakan bayar langsung saat di kasir / ke kurir.',
                    ]);
                }

                $orderModel->update($orderId, [
                    'metode_pembayaran'     => $requestedMethod,
                    'snap_token'            => null,
                    'payment_url'           => null,
                    'payment_status_detail' => null,
                ]);
                $order['snap_token']            = null;
                $order['payment_url']           = null;
                $order['payment_status_detail'] = null;
            }
        }

        $method = (string) $order['metode_pembayaran'];
        if (! MidtransService::isOnlineMethod($method)) {
            return $this->jsonResponse([
                'ok'      => true,
                'isCash'  => true,
                'method'  => $method,
                'message' => 'Pesanan ini menggunakan metode Tunai. Silakan lakukan pembayaran langsung ke kasir atau kurir.',
            ]);
        }

        if (! $this->midtrans->isConfigured()) {
            if ($this->midtrans->getConfig()->isDemoMode()) {
                $customer = (new UserModel())->find($userId) ?: [];
                $demoRef  = ! empty($order['midtrans_order_id'])
                    ? (string) $order['midtrans_order_id']
                    : 'DEMO-' . $order['kode_pesanan'];

                $orderModel->update($orderId, [
                    'midtrans_order_id'     => $demoRef,
                    'payment_status_detail' => 'pending',
                ]);

                return $this->jsonResponse([
                    'ok'      => true,
                    'demo'    => true,
                    'method'  => $method,
                    'message' => 'Popup Payment Gateway Demo siap digunakan.',
                    'payment' => [
                        'kind'          => 'order',
                        'targetId'      => $orderId,
                        'code'          => (string) $order['kode_pesanan'],
                        'ref'           => $demoRef,
                        'amount'        => (int) round((float) $order['total_harga']),
                        'method'        => $method,
                        'summaryTitle'  => 'Pembayaran Pesanan ' . $order['kode_pesanan'],
                        'customerName'  => (string) ($customer['nama'] ?? 'Customer ManganRek'),
                        'customerPhone' => (string) ($customer['no_hp'] ?? '081200000000'),
                        'customerEmail' => (string) ($customer['email'] ?? 'customer@foodorder.id'),
                        'qrisPayload'   => $this->buildDemoQrisString($demoRef, (int) round((float) $order['total_harga'])),
                    ],
                ]);
            }

            return $this->jsonResponse([
                'ok'            => false,
                'notConfigured' => true,
                'message'       => 'Midtrans belum dikonfigurasi. Isi midtrans.serverKey dan midtrans.clientKey di file .env terlebih dahulu.',
            ], 503);
        }

        $forceRefresh = (bool) $this->request->getPost('force_refresh');
        $failedStates = ['expire', 'cancel', 'deny', 'failure'];
        $hasUsableToken = ! empty($order['snap_token'])
            && ! $methodChanged
            && ! $forceRefresh
            && ! in_array(strtolower((string) ($order['payment_status_detail'] ?? '')), $failedStates, true);

        if ($hasUsableToken) {
            return $this->jsonResponse([
                'ok'              => true,
                'token'           => $order['snap_token'],
                'redirect_url'    => $order['payment_url'],
                'midtransOrderId' => $order['midtrans_order_id'],
                'method'          => $method,
                'clientKey'       => $this->midtrans->getConfig()->clientKey,
                'snapJsUrl'       => $this->midtrans->getConfig()->getSnapJsUrl(),
                'message'         => 'Sesi pembayaran siap dibuka.',
            ]);
        }

        $needRetrySuffix = ! empty($order['midtrans_order_id']) || $methodChanged || $forceRefresh;
        $midtransOrderId = MidtransService::generateMidtransOrderId((string) $order['kode_pesanan'], $needRetrySuffix);

        $items    = (new OrderItemModel())->getByOrderId($orderId);
        $customer = (new UserModel())->find($userId) ?: [];
        $payload  = $this->midtrans->buildOrderPayload($order, $items, $customer, $midtransOrderId);
        $snap     = $this->midtrans->createSnapTransaction($payload, $method);

        if (! $snap['ok']) {
            return $this->jsonResponse([
                'ok'      => false,
                'message' => $snap['error'] ?: 'Gagal membuat transaksi pembayaran Midtrans.',
            ], 502);
        }

        $orderModel->update($orderId, [
            'midtrans_order_id'     => $midtransOrderId,
            'snap_token'            => $snap['token'],
            'payment_url'           => $snap['redirect_url'],
            'payment_status_detail' => 'pending',
        ]);

        return $this->jsonResponse([
            'ok'              => true,
            'token'           => $snap['token'],
            'redirect_url'    => $snap['redirect_url'],
            'midtransOrderId' => $midtransOrderId,
            'method'          => $method,
            'clientKey'       => $this->midtrans->getConfig()->clientKey,
            'snapJsUrl'       => $this->midtrans->getConfig()->getSnapJsUrl(),
            'message'         => 'Popup pembayaran Midtrans siap digunakan.',
        ]);
    }

    /**
     * Sinkronisasi status pembayaran pesanan langsung dari Midtrans Core API v2.
     */
    public function checkOrderStatus(int $orderId)
    {
        $userId     = (int) session()->get('user_id');
        $orderModel = new OrderModel();
        $order      = $orderModel->where('id', $orderId)->where('user_id', $userId)->first();

        if (! $order) {
            return $this->jsonResponse(['ok' => false, 'message' => 'Pesanan tidak ditemukan.'], 404);
        }

        if ($order['status_pembayaran'] === 'lunas') {
            return $this->jsonResponse([
                'ok'                => true,
                'paid'              => true,
                'status_pembayaran' => 'lunas',
                'payment_type'      => $order['payment_type'],
                'message'           => 'Pembayaran sudah tercatat LUNAS.',
            ]);
        }

        $midtransOrderId = trim((string) ($order['midtrans_order_id'] ?? ''));
        if ($midtransOrderId === '') {
            return $this->jsonResponse([
                'ok'      => false,
                'paid'    => false,
                'message' => 'Belum ada sesi pembayaran Midtrans. Klik "Bayar Sekarang" terlebih dahulu.',
            ], 400);
        }

        $statusRes = $this->midtrans->getTransactionStatus($midtransOrderId);
        if (! $statusRes['ok'] || ! is_array($statusRes['data'])) {
            return $this->jsonResponse([
                'ok'      => false,
                'paid'    => false,
                'message' => $statusRes['error'] ?: 'Status transaksi belum tersedia di Midtrans. Selesaikan pilihan pembayaran di popup terlebih dahulu.',
            ], 200);
        }

        $applied = $this->applyOrderGatewayUpdate($orderModel, $order, $statusRes['data']);

        return $this->jsonResponse([
            'ok'                 => true,
            'paid'               => $applied['status_pembayaran'] === 'lunas',
            'status_pembayaran'  => $applied['status_pembayaran'],
            'transaction_status' => $applied['transaction_status'],
            'payment_type'       => $applied['payment_type'],
            'message'            => $applied['message'],
        ]);
    }

    /**
     * Buat atau ambil Snap Token Midtrans untuk DP Booking Tempat (Customer maupun Guest sesi aktif).
     */
    public function bookingToken(int $bookingId)
    {
        $resModel    = new ReservationModel();
        $reservation = $resModel->find($bookingId);

        if (! $reservation || ! $this->canAccessBooking($reservation)) {
            return $this->jsonResponse(['ok' => false, 'message' => 'Data booking tidak ditemukan atau akses ditolak.'], 404);
        }

        if ($reservation['status_booking'] === 'dibatalkan') {
            return $this->jsonResponse(['ok' => false, 'message' => 'Booking yang dibatalkan tidak dapat dibayar.'], 422);
        }

        if (($reservation['status_dp'] ?? 'belum_bayar') === 'lunas') {
            return $this->jsonResponse(['ok' => true, 'paid' => true, 'message' => 'DP booking ini sudah lunas.']);
        }

        $requestedMethod = strtolower(trim((string) $this->request->getPost('metode_dp')));
        $methodChanged   = false;
        if ($requestedMethod !== '' && in_array($requestedMethod, ['qris', 'transfer', 'ewallet'], true)) {
            if ($requestedMethod !== ($reservation['metode_dp'] ?? 'qris')) {
                $methodChanged            = true;
                $reservation['metode_dp'] = $requestedMethod;
                $resModel->update($bookingId, [
                    'metode_dp'             => $requestedMethod,
                    'snap_token'            => null,
                    'payment_url'           => null,
                    'payment_status_detail' => null,
                ]);
                $reservation['snap_token']            = null;
                $reservation['payment_url']           = null;
                $reservation['payment_status_detail'] = null;
            }
        }

        if (! $this->midtrans->isConfigured()) {
            if ($this->midtrans->getConfig()->isDemoMode()) {
                $demoRef = ! empty($reservation['midtrans_order_id'])
                    ? (string) $reservation['midtrans_order_id']
                    : 'DEMO-' . $reservation['kode_booking'];

                $resModel->update($bookingId, [
                    'midtrans_order_id'     => $demoRef,
                    'payment_status_detail' => 'pending',
                ]);

                $method = (string) ($reservation['metode_dp'] ?? 'qris');
                return $this->jsonResponse([
                    'ok'      => true,
                    'demo'    => true,
                    'method'  => $method,
                    'message' => 'Popup Payment Gateway Demo DP siap digunakan.',
                    'payment' => [
                        'kind'          => 'booking',
                        'targetId'      => $bookingId,
                        'code'          => (string) $reservation['kode_booking'],
                        'ref'           => $demoRef,
                        'amount'        => (int) round((float) ($reservation['dp_nominal'] ?? 50000)),
                        'method'        => $method,
                        'summaryTitle'  => 'DP Booking Tempat ' . $reservation['kode_booking'],
                        'customerName'  => (string) ($reservation['nama_pemesan'] ?? 'Tamu ManganRek'),
                        'customerPhone' => (string) ($reservation['no_hp'] ?? '081200000000'),
                        'customerEmail' => (string) ($reservation['email'] ?? 'guest@foodorder.id'),
                        'qrisPayload'   => $this->buildDemoQrisString($demoRef, (int) round((float) ($reservation['dp_nominal'] ?? 50000))),
                    ],
                ]);
            }

            return $this->jsonResponse([
                'ok'            => false,
                'notConfigured' => true,
                'message'       => 'Midtrans belum dikonfigurasi. Isi midtrans.serverKey dan midtrans.clientKey di file .env terlebih dahulu.',
            ], 503);
        }

        $method         = (string) ($reservation['metode_dp'] ?? 'qris');
        $forceRefresh   = (bool) $this->request->getPost('force_refresh');
        $failedStates   = ['expire', 'cancel', 'deny', 'failure'];
        $hasUsableToken = ! empty($reservation['snap_token'])
            && ! $methodChanged
            && ! $forceRefresh
            && ! in_array(strtolower((string) ($reservation['payment_status_detail'] ?? '')), $failedStates, true);

        if ($hasUsableToken) {
            return $this->jsonResponse([
                'ok'              => true,
                'token'           => $reservation['snap_token'],
                'redirect_url'    => $reservation['payment_url'],
                'midtransOrderId' => $reservation['midtrans_order_id'],
                'method'          => $method,
                'clientKey'       => $this->midtrans->getConfig()->clientKey,
                'snapJsUrl'       => $this->midtrans->getConfig()->getSnapJsUrl(),
                'message'         => 'Sesi pembayaran DP siap dibuka.',
            ]);
        }

        $needRetrySuffix = ! empty($reservation['midtrans_order_id']) || $methodChanged || $forceRefresh;
        $midtransOrderId = MidtransService::generateMidtransOrderId((string) $reservation['kode_booking'], $needRetrySuffix);
        $payload         = $this->midtrans->buildReservationPayload($reservation, $midtransOrderId);
        $snap            = $this->midtrans->createSnapTransaction($payload, $method);

        if (! $snap['ok']) {
            return $this->jsonResponse([
                'ok'      => false,
                'message' => $snap['error'] ?: 'Gagal membuat transaksi pembayaran DP Midtrans.',
            ], 502);
        }

        $resModel->update($bookingId, [
            'midtrans_order_id'     => $midtransOrderId,
            'snap_token'            => $snap['token'],
            'payment_url'           => $snap['redirect_url'],
            'payment_status_detail' => 'pending',
        ]);

        return $this->jsonResponse([
            'ok'              => true,
            'token'           => $snap['token'],
            'redirect_url'    => $snap['redirect_url'],
            'midtransOrderId' => $midtransOrderId,
            'method'          => $method,
            'clientKey'       => $this->midtrans->getConfig()->clientKey,
            'snapJsUrl'       => $this->midtrans->getConfig()->getSnapJsUrl(),
            'message'         => 'Popup pembayaran DP Midtrans siap digunakan.',
        ]);
    }

    /**
     * Sinkronisasi status pembayaran DP Booking dari Midtrans Core API v2.
     */
    public function checkBookingStatus(int $bookingId)
    {
        $resModel    = new ReservationModel();
        $reservation = $resModel->find($bookingId);

        if (! $reservation || ! $this->canAccessBooking($reservation)) {
            return $this->jsonResponse(['ok' => false, 'message' => 'Data booking tidak ditemukan atau akses ditolak.'], 404);
        }

        if (($reservation['status_dp'] ?? 'belum_bayar') === 'lunas') {
            return $this->jsonResponse([
                'ok'           => true,
                'paid'         => true,
                'status_dp'    => 'lunas',
                'payment_type' => $reservation['payment_type'] ?? null,
                'message'      => 'Pembayaran DP sudah tercatat LUNAS.',
            ]);
        }

        $midtransOrderId = trim((string) ($reservation['midtrans_order_id'] ?? ''));
        if ($midtransOrderId === '') {
            return $this->jsonResponse([
                'ok'      => false,
                'paid'    => false,
                'message' => 'Belum ada sesi pembayaran DP Midtrans. Klik "Bayar DP" terlebih dahulu.',
            ], 400);
        }

        $statusRes = $this->midtrans->getTransactionStatus($midtransOrderId);
        if (! $statusRes['ok'] || ! is_array($statusRes['data'])) {
            return $this->jsonResponse([
                'ok'      => false,
                'paid'    => false,
                'message' => $statusRes['error'] ?: 'Status transaksi DP belum tersedia di Midtrans.',
            ], 200);
        }

        $applied = $this->applyReservationGatewayUpdate($resModel, $reservation, $statusRes['data']);

        return $this->jsonResponse([
            'ok'                 => true,
            'paid'               => $applied['status_dp'] === 'lunas',
            'status_dp'          => $applied['status_dp'],
            'transaction_status' => $applied['transaction_status'],
            'payment_type'       => $applied['payment_type'],
            'message'            => $applied['message'],
        ]);
    }

    /**
     * Simulasi pembayaran berhasil (Mode Demo) untuk Pesanan Customer.
     */
    public function demoPayOrder(int $orderId)
    {
        if (! $this->midtrans->getConfig()->isDemoMode()) {
            return $this->jsonResponse(['ok' => false, 'message' => 'Mode Demo tidak aktif.'], 403);
        }

        $userId     = (int) session()->get('user_id');
        $orderModel = new OrderModel();
        $order      = $orderModel->where('id', $orderId)->where('user_id', $userId)->first();

        if (! $order) {
            return $this->jsonResponse(['ok' => false, 'message' => 'Pesanan tidak ditemukan.'], 404);
        }

        if ($order['status_pesanan'] === 'dibatalkan') {
            return $this->jsonResponse(['ok' => false, 'message' => 'Pesanan yang dibatalkan tidak dapat dibayar.'], 422);
        }

        if ($order['status_pembayaran'] === 'lunas') {
            return $this->jsonResponse(['ok' => true, 'paid' => true, 'message' => 'Pesanan ini sudah lunas.']);
        }

        $channel = $this->sanitizeDemoChannel((string) $this->request->getPost('channel'), (string) $order['metode_pembayaran']);
        $method  = $this->mapChannelToMethod($channel);
        $demoRef = ! empty($order['midtrans_order_id'])
            ? (string) $order['midtrans_order_id']
            : 'DEMO-' . $order['kode_pesanan'];
        $paidAt  = date('Y-m-d H:i:s');

        $orderModel->update($orderId, [
            'metode_pembayaran'     => $method,
            'status_pembayaran'     => 'lunas',
            'midtrans_order_id'     => $demoRef,
            'payment_type'          => $channel,
            'payment_status_detail' => 'settlement',
            'paid_at'               => $paidAt,
        ]);

        return $this->jsonResponse([
            'ok'           => true,
            'paid'         => true,
            'channel'      => $channel,
            'channelLabel' => midtrans_channel_label($channel),
            'ref'          => $demoRef,
            'paidAt'       => $paidAt,
            'message'      => 'Pembayaran via ' . midtrans_channel_label($channel) . ' berhasil diverifikasi LUNAS!',
        ]);
    }

    /**
     * Simulasi pembayaran berhasil (Mode Demo) untuk DP Booking Tempat.
     */
    public function demoPayBooking(int $bookingId)
    {
        if (! $this->midtrans->getConfig()->isDemoMode()) {
            return $this->jsonResponse(['ok' => false, 'message' => 'Mode Demo tidak aktif.'], 403);
        }

        $resModel    = new ReservationModel();
        $reservation = $resModel->find($bookingId);

        if (! $reservation || ! $this->canAccessBooking($reservation)) {
            return $this->jsonResponse(['ok' => false, 'message' => 'Data booking tidak ditemukan atau akses ditolak.'], 404);
        }

        if ($reservation['status_booking'] === 'dibatalkan') {
            return $this->jsonResponse(['ok' => false, 'message' => 'Booking yang dibatalkan tidak dapat dibayar.'], 422);
        }

        if (($reservation['status_dp'] ?? 'belum_bayar') === 'lunas') {
            return $this->jsonResponse(['ok' => true, 'paid' => true, 'message' => 'DP booking ini sudah lunas.']);
        }

        $channel = $this->sanitizeDemoChannel((string) $this->request->getPost('channel'), (string) ($reservation['metode_dp'] ?? 'qris'));
        $method  = $this->mapChannelToMethod($channel);
        $demoRef = ! empty($reservation['midtrans_order_id'])
            ? (string) $reservation['midtrans_order_id']
            : 'DEMO-' . $reservation['kode_booking'];
        $paidAt  = date('Y-m-d H:i:s');

        $resModel->update($bookingId, [
            'metode_dp'             => $method,
            'status_dp'             => 'lunas',
            'midtrans_order_id'     => $demoRef,
            'payment_type'          => $channel,
            'payment_status_detail' => 'settlement',
            'paid_at'               => $paidAt,
        ]);

        return $this->jsonResponse([
            'ok'           => true,
            'paid'         => true,
            'channel'      => $channel,
            'channelLabel' => midtrans_channel_label($channel),
            'ref'          => $demoRef,
            'paidAt'       => $paidAt,
            'message'      => 'Pembayaran DP via ' . midtrans_channel_label($channel) . ' berhasil diverifikasi LUNAS!',
        ]);
    }

    /**
     * Webhook HTTP Notification resmi dari Midtrans (bebas CSRF, wajib lolos validasi signature SHA-512).
     */
    public function midtransNotification()
    {
        $payload = json_decode((string) $this->request->getBody(), true);
        if (! is_array($payload)) {
            $payload = $this->request->getPost();
        }

        $orderId      = (string) ($payload['order_id'] ?? '');
        $statusCode   = (string) ($payload['status_code'] ?? '');
        $grossAmount  = (string) ($payload['gross_amount'] ?? '');
        $signatureKey = (string) ($payload['signature_key'] ?? '');

        if ($orderId === '' || $statusCode === '' || $grossAmount === '' || $signatureKey === '') {
            return $this->response->setStatusCode(400)->setJSON([
                'ok'      => false,
                'message' => 'Payload notifikasi Midtrans tidak lengkap.',
            ]);
        }

        if (! $this->midtrans->verifySignature($orderId, $statusCode, $grossAmount, $signatureKey)) {
            log_message('warning', 'Midtrans webhook invalid signature for order_id={id}', ['id' => $orderId]);
            return $this->response->setStatusCode(403)->setJSON([
                'ok'      => false,
                'message' => 'Signature key tidak valid.',
            ]);
        }

        // 1. Cari di tabel orders
        $orderModel = new OrderModel();
        $order      = $orderModel->where('midtrans_order_id', $orderId)->first();
        if (! $order) {
            $order = $orderModel->where('kode_pesanan', $orderId)->first();
        }

        if ($order) {
            $applied = $this->applyOrderGatewayUpdate($orderModel, $order, $payload);
            return $this->response->setStatusCode(200)->setJSON([
                'ok'      => true,
                'target'  => 'order',
                'status'  => $applied['status_pembayaran'],
                'message' => $applied['message'],
            ]);
        }

        // 2. Cari di tabel reservations (DP Booking)
        $resModel    = new ReservationModel();
        $reservation = $resModel->where('midtrans_order_id', $orderId)->first();
        if (! $reservation) {
            $reservation = $resModel->where('kode_booking', $orderId)->first();
        }

        if ($reservation) {
            $applied = $this->applyReservationGatewayUpdate($resModel, $reservation, $payload);
            return $this->response->setStatusCode(200)->setJSON([
                'ok'      => true,
                'target'  => 'reservation',
                'status'  => $applied['status_dp'],
                'message' => $applied['message'],
            ]);
        }

        return $this->response->setStatusCode(404)->setJSON([
            'ok'      => false,
            'message' => 'Transaksi tidak ditemukan di database.',
        ]);
    }

    private function applyOrderGatewayUpdate(OrderModel $orderModel, array $order, array $txData): array
    {
        $txStatus    = strtolower((string) ($txData['transaction_status'] ?? 'pending'));
        $fraudStatus = isset($txData['fraud_status']) ? (string) $txData['fraud_status'] : null;
        $paymentType = ! empty($txData['payment_type']) ? (string) $txData['payment_type'] : ($order['payment_type'] ?? null);
        $mapped      = MidtransService::mapTransactionStatus($txStatus, $fraudStatus);

        $updateData = [
            'payment_type'          => $paymentType,
            'payment_status_detail' => $txStatus,
        ];

        if ($mapped === 'lunas') {
            $updateData['status_pembayaran'] = 'lunas';
            if (empty($order['paid_at'])) {
                $updateData['paid_at'] = date('Y-m-d H:i:s');
            }
            $message = 'Pembayaran berhasil terverifikasi LUNAS melalui Midtrans.';
        } elseif ($mapped === 'gagal') {
            $updateData['status_pembayaran'] = 'belum_bayar';
            $updateData['snap_token']        = null;
            $updateData['payment_url']       = null;
            $message = 'Transaksi pembayaran ' . strtoupper($txStatus) . '. Klik "Bayar Sekarang" untuk membuat kode pembayaran baru.';
        } else {
            $updateData['status_pembayaran'] = 'belum_bayar';
            $message = 'Pembayaran masih berstatus PENDING. Selesaikan pembayaran pada aplikasi bank/e-wallet Anda lalu cek status kembali.';
        }

        $orderModel->update((int) $order['id'], $updateData);

        return [
            'status_pembayaran'  => $updateData['status_pembayaran'],
            'transaction_status' => $txStatus,
            'payment_type'       => $paymentType,
            'message'            => $message,
        ];
    }

    private function applyReservationGatewayUpdate(ReservationModel $resModel, array $reservation, array $txData): array
    {
        $txStatus    = strtolower((string) ($txData['transaction_status'] ?? 'pending'));
        $fraudStatus = isset($txData['fraud_status']) ? (string) $txData['fraud_status'] : null;
        $paymentType = ! empty($txData['payment_type']) ? (string) $txData['payment_type'] : ($reservation['payment_type'] ?? null);
        $mapped      = MidtransService::mapTransactionStatus($txStatus, $fraudStatus);

        $updateData = [
            'payment_type'          => $paymentType,
            'payment_status_detail' => $txStatus,
        ];

        if ($mapped === 'lunas') {
            $updateData['status_dp'] = 'lunas';
            if (empty($reservation['paid_at'])) {
                $updateData['paid_at'] = date('Y-m-d H:i:s');
            }
            $message = 'Pembayaran DP booking terverifikasi LUNAS melalui Midtrans.';
        } elseif ($mapped === 'gagal') {
            $updateData['status_dp']   = 'belum_bayar';
            $updateData['snap_token']  = null;
            $updateData['payment_url'] = null;
            $message = 'Transaksi DP ' . strtoupper($txStatus) . '. Klik "Bayar DP" untuk membuat kode pembayaran baru.';
        } else {
            $updateData['status_dp'] = 'belum_bayar';
            $message = 'Pembayaran DP masih berstatus PENDING. Selesaikan pembayaran lalu klik "Cek Status DP".';
        }

        $resModel->update((int) $reservation['id'], $updateData);

        return [
            'status_dp'          => $updateData['status_dp'],
            'transaction_status' => $txStatus,
            'payment_type'       => $paymentType,
            'message'            => $message,
        ];
    }

    private function canAccessBooking(array $reservation): bool
    {
        if (session()->get('isLoggedIn')) {
            $role   = (string) session()->get('user_role');
            $userId = (int) session()->get('user_id');

            if (in_array($role, ['admin', 'kasir'], true)) {
                return true;
            }
            if (! empty($reservation['user_id']) && (int) $reservation['user_id'] === $userId) {
                return true;
            }
        }

        $guestIds = session()->get('guest_booking_ids');
        if (is_array($guestIds) && in_array((int) $reservation['id'], $guestIds, true)) {
            return true;
        }

        return false;
    }

    private function sanitizeDemoChannel(string $channel, string $fallbackMethod): string
    {
        $allowed = [
            'qris', 'bca_va', 'bni_va', 'bri_va', 'echannel',
            'permata_va', 'cimb_va', 'gopay', 'shopeepay', 'dana', 'ovo',
        ];
        $clean = strtolower(trim($channel));
        if (in_array($clean, $allowed, true)) {
            return $clean;
        }

        return match ($fallbackMethod) {
            'transfer' => 'bca_va',
            'ewallet'  => 'gopay',
            default    => 'qris',
        };
    }

    private function mapChannelToMethod(string $channel): string
    {
        if ($channel === 'qris') {
            return 'qris';
        }
        if (in_array($channel, ['gopay', 'shopeepay', 'dana', 'ovo'], true)) {
            return 'ewallet';
        }
        return 'transfer';
    }

    private function buildDemoQrisString(string $ref, int $amount): string
    {
        // Format string bergaya EMVCo QRIS untuk simulasi demo (scannable oleh QR reader)
        $amtStr = (string) max(1, $amount);
        return '00020101021226580014ID.CO.QRIS.WWW0118936009110000180890215ID10260000180890303UMI52045812530336054'
            . str_pad((string) strlen($amtStr), 2, '0', STR_PAD_LEFT) . $amtStr
            . '5802ID5919MANGANREK FOODORDER6008SURABAYA61056027562'
            . str_pad((string) (strlen($ref) + 4), 2, '0', STR_PAD_LEFT) . '05'
            . str_pad((string) strlen($ref), 2, '0', STR_PAD_LEFT) . $ref
            . '6304DEMO';
    }

    private function jsonResponse(array $payload, int $statusCode = 200)
    {
        $payload['csrfHash'] = csrf_hash();
        return $this->response->setStatusCode($statusCode)->setJSON($payload);
    }
}
