<?php

namespace App\Controllers;

use App\Libraries\OrderService;
use App\Models\EmailLogModel;
use App\Models\EticketModel;
use App\Models\EventModel;
use App\Models\OrderItemModel;
use App\Models\OrderModel;
use App\Models\PaymentModel;
use App\Models\TicketTypeModel;

class OrderController extends BaseController
{
    /**
     * Step 3 Customer: Halaman Isi Data Pemesan & Konfirmasi Checkout (terpisah dari Step 2 Pilih Tiket).
     */
    public function review()
    {
        $eventId    = (int) $this->request->getPost('event_id');
        $quantities = (array) $this->request->getPost('qty');

        $eventModel      = new EventModel();
        $ticketTypeModel = new TicketTypeModel();

        $event = $eventModel->find($eventId);
        if (! $event || $event['status'] !== 'published') {
            return redirect()->to('/konser')->with('error', 'Acara konser tidak tersedia.');
        }

        $selectedItems = [];
        $subtotal      = 0;
        $totalQty      = 0;

        foreach ($quantities as $ticketTypeId => $qty) {
            $qty = (int) $qty;
            if ($qty <= 0) {
                continue;
            }
            $tt = $ticketTypeModel->find((int) $ticketTypeId);
            if (! $tt || (int) $tt['event_id'] !== $eventId || (int) $tt['is_active'] !== 1) {
                return redirect()->back()->with('error', 'Kategori tiket tidak valid.');
            }
            $remaining = (int) $tt['quota'] - (int) $tt['sold'];
            if ($qty > $remaining) {
                return redirect()->back()->with('error', "Kuota tiket {$tt['name']} tersisa {$remaining} tiket.");
            }
            if ($qty > (int) $tt['max_per_order']) {
                return redirect()->back()->with('error', "Maksimal pembelian {$tt['name']} adalah {$tt['max_per_order']} tiket.");
            }

            $itemSub = (int) $tt['price'] * $qty;
            $subtotal += $itemSub;
            $totalQty += $qty;
            $selectedItems[] = [
                'ticket_type' => $tt,
                'quantity'    => $qty,
                'subtotal'    => $itemSub,
            ];
        }

        if ($totalQty === 0) {
            return redirect()->back()->with('error', 'Pilih minimal 1 kategori tiket sebelum menuju Checkout.');
        }

        $feePerTicket = (int) tiketin_setting('service_fee_per_ticket', '10000');
        $feeMax       = (int) tiketin_setting('service_fee_max', '25000');
        $serviceFee   = min($feeMax, $totalQty * $feePerTicket);
        $totalAmount  = $subtotal + $serviceFee;

        return view('user/checkout', [
            'title'         => 'Checkout & Data Pemesan | TIKETIN',
            'event'         => $event,
            'selectedItems' => $selectedItems,
            'totalQty'      => $totalQty,
            'subtotal'      => $subtotal,
            'serviceFee'    => $serviceFee,
            'totalAmount'   => $totalAmount,
        ]);
    }

    /**
     * Step 3 -> Step 4: Simpan Pesanan & Kirim Data Pembayaran ke Payment Gateway.
     */
    public function checkout()
    {
        $eventId       = (int) $this->request->getPost('event_id');
        $quantities    = (array) $this->request->getPost('qty');
        $paymentMethod = trim((string) $this->request->getPost('payment_method')) ?: 'va_bca';
        $buyerName     = trim((string) $this->request->getPost('buyer_name')) ?: (string) session()->get('user_name');
        $buyerEmail    = trim((string) $this->request->getPost('buyer_email')) ?: (string) session()->get('user_email');
        $buyerPhone    = trim((string) $this->request->getPost('buyer_phone')) ?: (string) session()->get('user_phone');

        $eventModel      = new EventModel();
        $ticketTypeModel = new TicketTypeModel();

        $event = $eventModel->find($eventId);
        if (! $event || $event['status'] !== 'published') {
            return redirect()->back()->with('error', 'Acara konser tidak tersedia untuk pemesanan.');
        }

        $selectedItems = [];
        $subtotal      = 0;
        $totalQty      = 0;

        foreach ($quantities as $ticketTypeId => $qty) {
            $qty = (int) $qty;
            if ($qty <= 0) {
                continue;
            }
            $tt = $ticketTypeModel->find((int) $ticketTypeId);
            if (! $tt || (int) $tt['event_id'] !== $eventId || (int) $tt['is_active'] !== 1) {
                return redirect()->back()->with('error', 'Kategori tiket tidak valid.');
            }
            $remaining = (int) $tt['quota'] - (int) $tt['sold'];
            if ($qty > $remaining) {
                return redirect()->back()->with('error', "Kuota tiket {$tt['name']} hanya tersisa {$remaining} tiket.");
            }
            if ($qty > (int) $tt['max_per_order']) {
                return redirect()->back()->with('error', "Maksimal pembelian {$tt['name']} adalah {$tt['max_per_order']} tiket per transaksi.");
            }

            $itemSub = (int) $tt['price'] * $qty;
            $subtotal += $itemSub;
            $totalQty += $qty;
            $selectedItems[] = [
                'ticket_type' => $tt,
                'quantity'    => $qty,
                'subtotal'    => $itemSub,
            ];
        }

        if ($totalQty === 0) {
            return redirect()->back()->with('error', 'Pilih minimal 1 tiket terlebih dahulu.');
        }

        $feePerTicket = (int) tiketin_setting('service_fee_per_ticket', '10000');
        $feeMax       = (int) tiketin_setting('service_fee_max', '25000');
        $serviceFee   = min($feeMax, $totalQty * $feePerTicket);
        $totalAmount  = $subtotal + $serviceFee;

        $db             = \Config\Database::connect();
        $orderModel     = new OrderModel();
        $orderItemModel = new OrderItemModel();
        $paymentModel   = new PaymentModel();

        $db->transStart();

        $orderCode = generate_order_code();
        $orderId   = $orderModel->insert([
            'order_code'   => $orderCode,
            'user_id'      => (int) session()->get('user_id'),
            'event_id'     => $eventId,
            'buyer_name'   => $buyerName,
            'buyer_email'  => $buyerEmail,
            'buyer_phone'  => $buyerPhone ?: '-',
            'subtotal'     => $subtotal,
            'service_fee'  => $serviceFee,
            'total_amount' => $totalAmount,
            'status'       => 'pending',
            'expires_at'   => date('Y-m-d H:i:s', strtotime('+24 hours')),
        ]);

        foreach ($selectedItems as $row) {
            $tt = $row['ticket_type'];
            $orderItemModel->insert([
                'order_id'       => $orderId,
                'ticket_type_id' => $tt['id'],
                'ticket_name'    => $tt['name'],
                'unit_price'     => $tt['price'],
                'quantity'       => $row['quantity'],
                'subtotal'       => $row['subtotal'],
            ]);

            $ticketTypeModel->update($tt['id'], [
                'sold' => (int) $tt['sold'] + $row['quantity'],
            ]);
        }

        $paymentModel->insert([
            'order_id'       => $orderId,
            'payment_code'   => generate_payment_code(),
            'method'         => $paymentMethod,
            'account_number' => payment_account_for_method($paymentMethod, $buyerPhone),
            'amount'         => $totalAmount,
            'status'         => 'unpaid',
        ]);

        $db->transComplete();

        if (! $db->transStatus()) {
            return redirect()->back()->with('error', 'Terjadi kesalahan saat memproses pesanan. Silakan coba lagi.');
        }

        return redirect()->to('/pesanan/' . $orderId)->with('success', "Pesanan {$orderCode} berhasil dibuat! Silakan lanjutkan pembayaran melalui Payment Gateway.");
    }

    public function myOrders()
    {
        $userId        = (int) session()->get('user_id');
        $orderModel    = new OrderModel();
        $eticketModel  = new EticketModel();
        $emailLogModel = new EmailLogModel();

        return view('user/orders', [
            'title'     => 'Pesanan & Tiket Saya | TIKETIN',
            'orders'    => $orderModel->getByUser($userId),
            'etickets'  => $eticketModel->getByUser($userId),
            'emailLogs' => $emailLogModel->where('user_id', $userId)->orderBy('created_at', 'DESC')->findAll(10),
        ]);
    }

    public function show(int $id)
    {
        $orderModel = new OrderModel();
        $order      = $orderModel->getOrderWithDetails($id);

        if (! $order) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Pesanan tidak ditemukan.');
        }

        if ((int) $order['user_id'] !== (int) session()->get('user_id') && session()->get('user_role') !== 'admin') {
            return redirect()->to('/pesanan')->with('error', 'Anda tidak memiliki akses ke pesanan ini.');
        }

        $emailLogs = (new EmailLogModel())->where('order_id', $id)->orderBy('created_at', 'DESC')->findAll();

        return view('user/order_detail', [
            'title'         => 'Pembayaran & Pesanan ' . $order['order_code'] . ' | TIKETIN',
            'order'         => $order,
            'emailLogs'     => $emailLogs,
            'webhookSecret' => tiketin_setting('webhook_secret', 'TIKETIN-WH-SECRET-2026'),
        ]);
    }

    public function submitPayment(int $id)
    {
        $orderModel   = new OrderModel();
        $paymentModel = new PaymentModel();
        $order        = $orderModel->find($id);

        if (! $order || (int) $order['user_id'] !== (int) session()->get('user_id')) {
            return redirect()->to('/pesanan')->with('error', 'Pesanan tidak ditemukan.');
        }

        if ($order['status'] !== 'pending') {
            return redirect()->to('/pesanan/' . $id)->with('error', 'Status pesanan ini tidak dapat dibayar lagi.');
        }

        $payment = $paymentModel->where('order_id', $id)->first();
        $mode    = (string) $this->request->getPost('payment_mode');

        $method = trim((string) $this->request->getPost('method'));
        if ($method && $payment) {
            $paymentModel->update($payment['id'], [
                'method'         => $method,
                'account_number' => payment_account_for_method($method, $order['buyer_phone']),
            ]);
            $payment = $paymentModel->find($payment['id']);
        }

        // Opsi 1: Simulasi Payment Gateway -> Callback Webhook -> Terverifikasi & Terbit E-Ticket + Email
        if ($mode === 'instant') {
            $service    = new OrderService();
            $channel    = strtoupper((string) ($payment['method'] ?? 'QRIS'));
            $gatewayRef = 'GW-' . strtoupper(bin2hex(random_bytes(4)));
            $payload    = json_encode([
                'received_at' => date('Y-m-d H:i:s'),
                'event'       => 'payment.settled',
                'channel'     => $channel,
                'order_code'  => $order['order_code'],
                'gateway_ref' => $gatewayRef,
                'status'      => 'PAID',
            ]);

            $service->approveOrderAndGenerateEtickets(
                $id,
                null,
                "Pembayaran terverifikasi otomatis melalui Webhook Payment Gateway ({$channel})",
                $gatewayRef,
                $payload
            );

            return redirect()->to('/pesanan/' . $id)->with('success', 'Notifikasi Webhook Payment Gateway diterima! Pembayaran terverifikasi, E-Ticket (QR Code) & Email Notifikasi telah diterbitkan.');
        }

        // Opsi 2: Transfer Bank Manual -> Upload Bukti -> Menunggu Verifikasi Admin
        $proofPath = $payment['proof_file'] ?? null;
        $file      = $this->request->getFile('proof_file');
        if ($file && $file->isValid() && ! $file->hasMoved()) {
            $allowedExt = ['jpg', 'jpeg', 'png', 'webp', 'pdf'];
            $ext        = strtolower((string) $file->getClientExtension());
            if (! in_array($ext, $allowedExt, true)) {
                return redirect()->back()->with('error', 'Format bukti pembayaran harus JPG, PNG, WEBP, atau PDF.');
            }
            $uploadDir = FCPATH . 'uploads/proofs';
            if (! is_dir($uploadDir)) {
                mkdir($uploadDir, 0775, true);
            }
            $newName = 'proof_' . $order['order_code'] . '_' . time() . '.' . $ext;
            $file->move($uploadDir, $newName);
            $proofPath = 'uploads/proofs/' . $newName;
        }

        $now = date('Y-m-d H:i:s');
        $orderModel->update($id, ['status' => 'waiting_verification']);
        if ($payment) {
            $paymentModel->update($payment['id'], [
                'status'     => 'waiting_verification',
                'proof_file' => $proofPath,
                'paid_at'    => $now,
            ]);
        }

        return redirect()->to('/pesanan/' . $id)->with('success', 'Bukti Transfer Bank diterima! Menunggu verifikasi Admin untuk penerbitan E-Ticket.');
    }

    public function cancel(int $id)
    {
        $orderModel = new OrderModel();
        $order      = $orderModel->find($id);

        if (! $order || (int) $order['user_id'] !== (int) session()->get('user_id')) {
            return redirect()->to('/pesanan')->with('error', 'Pesanan tidak ditemukan.');
        }

        if ($order['status'] !== 'pending') {
            return redirect()->to('/pesanan/' . $id)->with('error', 'Hanya pesanan yang belum dibayar yang dapat dibatalkan.');
        }

        $service = new OrderService();
        $service->cancelOrderAndRestoreQuota($id, null, 'Dibatalkan oleh Customer');

        return redirect()->to('/pesanan/' . $id)->with('success', 'Pesanan berhasil dibatalkan dan kuota tiket telah dikembalikan.');
    }

    public function eticket(string $ticketCode)
    {
        $eticketModel = new EticketModel();
        $eticket      = $eticketModel->findByTicketCode($ticketCode);

        if (! $eticket) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('E-Ticket tidak ditemukan.');
        }

        $role = session()->get('user_role');
        if ((int) $eticket['user_id'] !== (int) session()->get('user_id') && ! in_array($role, ['admin', 'officer', 'organizer'], true)) {
            return redirect()->to('/pesanan')->with('error', 'Anda tidak memiliki akses ke E-Ticket ini.');
        }

        return view('user/eticket', [
            'title'   => 'E-Ticket ' . $eticket['ticket_code'] . ' | TIKETIN',
            'eticket' => $eticket,
        ]);
    }
}
