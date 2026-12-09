<?php

namespace App\Libraries;

use App\Models\EmailLogModel;
use App\Models\EticketModel;
use App\Models\EventModel;
use App\Models\OrderItemModel;
use App\Models\OrderModel;
use App\Models\PaymentModel;
use App\Models\TicketTypeModel;

class OrderService
{
    protected $db;
    protected OrderModel $orderModel;
    protected OrderItemModel $orderItemModel;
    protected PaymentModel $paymentModel;
    protected TicketTypeModel $ticketTypeModel;
    protected EticketModel $eticketModel;
    protected EmailLogModel $emailLogModel;

    public function __construct()
    {
        $this->db              = \Config\Database::connect();
        $this->orderModel      = new OrderModel();
        $this->orderItemModel  = new OrderItemModel();
        $this->paymentModel    = new PaymentModel();
        $this->ticketTypeModel = new TicketTypeModel();
        $this->eticketModel    = new EticketModel();
        $this->emailLogModel   = new EmailLogModel();
    }

    /**
     * Step 5 & 6: Verifikasi pembayaran (dari Webhook Payment Gateway atau Admin),
     * terbitkan E-Ticket (QR Code), dan kirim Email Notifikasi.
     */
    public function approveOrderAndGenerateEtickets(
        int $orderId,
        ?int $verifiedBy = null,
        string $note = 'Pembayaran terverifikasi via Payment Gateway',
        ?string $gatewayRef = null,
        ?string $webhookPayload = null
    ): bool {
        $order = $this->orderModel->find($orderId);
        if (! $order || in_array($order['status'], ['paid', 'cancelled', 'refunded'], true)) {
            return false;
        }

        $now = date('Y-m-d H:i:s');
        $this->db->transStart();

        $this->orderModel->update($orderId, [
            'status'  => 'paid',
            'paid_at' => $now,
        ]);

        $payment = $this->paymentModel->where('order_id', $orderId)->first();
        if ($payment) {
            $updatePay = [
                'status'      => 'verified',
                'paid_at'     => $payment['paid_at'] ?: $now,
                'verified_by' => $verifiedBy,
                'verified_at' => $now,
                'admin_note'  => $note,
            ];
            if ($gatewayRef !== null) {
                $updatePay['gateway_ref'] = $gatewayRef;
            }
            if ($webhookPayload !== null) {
                $updatePay['webhook_payload'] = $webhookPayload;
            }
            $this->paymentModel->update($payment['id'], $updatePay);
        }

        $generatedCodes = [];
        $existingCount  = $this->eticketModel->where('order_id', $orderId)->countAllResults();
        if ($existingCount === 0) {
            $items = $this->orderItemModel->where('order_id', $orderId)->findAll();
            foreach ($items as $item) {
                $ticketType = $this->ticketTypeModel->find($item['ticket_type_id']);
                $gateInfo   = $ticketType['gate_info'] ?? 'Gate Utama';
                $qty        = (int) $item['quantity'];

                for ($i = 0; $i < $qty; $i++) {
                    $code = generate_ticket_code((int) $order['event_id']);
                    $this->eticketModel->insert([
                        'order_id'       => $orderId,
                        'order_item_id'  => $item['id'],
                        'event_id'       => $order['event_id'],
                        'ticket_type_id' => $item['ticket_type_id'],
                        'user_id'        => $order['user_id'],
                        'ticket_code'    => $code,
                        'holder_name'    => $order['buyer_name'],
                        'holder_email'   => $order['buyer_email'],
                        'gate_info'      => $gateInfo,
                        'status'         => 'valid',
                    ]);
                    $generatedCodes[] = "- {$code} ({$item['ticket_name']} • {$gateInfo})";
                }
            }
        }

        // Kirim / catat Email Notifikasi E-Ticket & Transaksi (Integrasi Eksternal)
        $event      = (new EventModel())->find($order['event_id']);
        $eventTitle = $event['title'] ?? 'Konser TIKETIN';
        $bodyLines  = [
            "Halo {$order['buyer_name']},",
            '',
            "Pembayaran untuk pesanan {$order['order_code']} telah BERHASIL DIVERIFIKASI.",
            "Acara: {$eventTitle}",
            'Total Dibayar: ' . format_rupiah($order['total_amount']),
            '',
            'Daftar E-Ticket (QR Code) Anda yang siap digunakan:',
            implode("\n", $generatedCodes),
            '',
            'Silakan buka menu "Tiket Saya" di aplikasi TIKETIN untuk menampilkan QR Code saat check-in di gerbang venue bersama Ticket Officer.',
        ];

        $this->emailLogModel->insert([
            'user_id'         => $order['user_id'],
            'order_id'        => $orderId,
            'recipient_email' => $order['buyer_email'],
            'subject'         => "[TIKETIN] E-Ticket Siap Digunakan | {$eventTitle} ({$order['order_code']})",
            'body'            => implode("\n", $bodyLines),
            'type'            => 'eticket',
            'status'          => 'sent',
        ]);

        $this->db->transComplete();
        return $this->db->transStatus();
    }

    /**
     * Batalkan pesanan belum lunas dan kembalikan kuota tiket secara atomik.
     */
    public function cancelOrderAndRestoreQuota(int $orderId, ?int $adminId = null, string $reason = 'Dibatalkan'): bool
    {
        $order = $this->orderModel->find($orderId);
        if (! $order || in_array($order['status'], ['cancelled', 'refunded'], true)) {
            return false;
        }

        $this->db->transStart();

        $this->orderModel->update($orderId, [
            'status' => 'cancelled',
            'notes'  => trim(($order['notes'] ? $order['notes'] . ' | ' : '') . $reason),
        ]);

        $payment = $this->paymentModel->where('order_id', $orderId)->first();
        if ($payment) {
            $this->paymentModel->update($payment['id'], [
                'status'      => 'rejected',
                'verified_by' => $adminId,
                'verified_at' => date('Y-m-d H:i:s'),
                'admin_note'  => $reason,
            ]);
        }

        $this->restoreQuotaAndRevokeTickets($orderId);

        $this->db->transComplete();
        return $this->db->transStatus();
    }

    /**
     * Kelola Refund (Admin): Kembalikan dana transaksi lunas, nonaktifkan E-Ticket, pulihkan kuota, & kirim notifikasi email.
     */
    public function refundOrder(int $orderId, int $adminId, string $reason = 'Permintaan refund disetujui Admin'): bool
    {
        $order = $this->orderModel->find($orderId);
        if (! $order || $order['status'] !== 'paid') {
            return false;
        }

        // Pastikan tidak ada tiket yang sudah check-in
        $usedCount = $this->eticketModel
            ->where('order_id', $orderId)
            ->where('status', 'used')
            ->countAllResults();
        if ($usedCount > 0) {
            return false;
        }

        $now = date('Y-m-d H:i:s');
        $this->db->transStart();

        $this->orderModel->update($orderId, [
            'status'        => 'refunded',
            'refund_reason' => $reason,
            'refunded_at'   => $now,
            'refunded_by'   => $adminId,
        ]);

        $payment = $this->paymentModel->where('order_id', $orderId)->first();
        if ($payment) {
            $this->paymentModel->update($payment['id'], [
                'status'      => 'refunded',
                'verified_by' => $adminId,
                'verified_at' => $now,
                'admin_note'  => 'REFUND: ' . $reason,
            ]);
        }

        $this->restoreQuotaAndRevokeTickets($orderId);

        $this->emailLogModel->insert([
            'user_id'         => $order['user_id'],
            'order_id'        => $orderId,
            'recipient_email' => $order['buyer_email'],
            'subject'         => "[TIKETIN] Konfirmasi Refund Pesanan {$order['order_code']}",
            'body'            => "Halo {$order['buyer_name']},\n\nRefund sebesar " . format_rupiah($order['total_amount']) . " untuk pesanan {$order['order_code']} telah diproses oleh Admin.\nAlasan: {$reason}\nSemua E-Ticket terkait telah dinonaktifkan.",
            'type'            => 'refund',
            'status'          => 'sent',
        ]);

        $this->db->transComplete();
        return $this->db->transStatus();
    }

    private function restoreQuotaAndRevokeTickets(int $orderId): void
    {
        $items = $this->orderItemModel->where('order_id', $orderId)->findAll();
        foreach ($items as $item) {
            $tt = $this->ticketTypeModel->find($item['ticket_type_id']);
            if ($tt) {
                $newSold = max(0, (int) $tt['sold'] - (int) $item['quantity']);
                $this->ticketTypeModel->update($tt['id'], ['sold' => $newSold]);
            }
        }

        $this->eticketModel->where('order_id', $orderId)->set(['status' => 'revoked'])->update();
    }
}
