<?php

namespace App\Controllers;

use App\Libraries\OrderService;
use App\Models\OrderModel;
use App\Models\PaymentModel;

/**
 * Integrasi Eksternal: Endpoint Webhook / Callback dari Payment Gateway
 * Menerima notifikasi pembayaran (VA, QRIS, E-Wallet, Transfer Bank) -> Step 5 Verifikasi & Terbit E-Ticket.
 */
class PaymentWebhookController extends BaseController
{
    public function handle()
    {
        $json = $this->request->getJSON(true);
        $data = is_array($json) && ! empty($json) ? $json : $this->request->getPost();

        $orderCode   = trim((string) ($data['order_code'] ?? ''));
        $paymentCode = trim((string) ($data['payment_code'] ?? ''));
        $status      = strtoupper(trim((string) ($data['status'] ?? 'PAID')));
        $channel     = trim((string) ($data['channel'] ?? 'PAYMENT_GATEWAY'));
        $secret      = trim((string) ($data['webhook_secret'] ?? $this->request->getHeaderLine('X-Webhook-Secret')));

        $expectedSecret = tiketin_setting('webhook_secret', 'TIKETIN-WH-SECRET-2026');
        if ($secret !== '' && $secret !== $expectedSecret) {
            return $this->response->setStatusCode(403)->setJSON([
                'ok'      => false,
                'message' => 'Signature / Webhook Secret tidak valid.',
            ]);
        }

        $orderModel   = new OrderModel();
        $paymentModel = new PaymentModel();

        $order = null;
        if ($orderCode !== '') {
            $order = $orderModel->where('order_code', $orderCode)->first();
        } elseif ($paymentCode !== '') {
            $pay = $paymentModel->where('payment_code', $paymentCode)->first();
            if ($pay) {
                $order = $orderModel->find($pay['order_id']);
            }
        }

        if (! $order) {
            return $this->response->setStatusCode(404)->setJSON([
                'ok'      => false,
                'message' => 'Pesanan tidak ditemukan.',
            ]);
        }

        $service    = new OrderService();
        $gatewayRef = trim((string) ($data['gateway_ref'] ?? ('GW-' . strtoupper(bin2hex(random_bytes(4))))));
        $payloadStr = json_encode([
            'received_at' => date('Y-m-d H:i:s'),
            'event'       => 'payment.' . strtolower($status),
            'channel'     => $channel,
            'order_code'  => $order['order_code'],
            'gateway_ref' => $gatewayRef,
            'status'      => $status,
        ]);

        if (in_array($status, ['PAID', 'SETTLED', 'SUCCESS'], true)) {
            $ok = $service->approveOrderAndGenerateEtickets(
                (int) $order['id'],
                null,
                "Pembayaran terverifikasi otomatis via Webhook Payment Gateway ({$channel})",
                $gatewayRef,
                $payloadStr
            );

            return $this->response->setJSON([
                'ok'          => $ok,
                'order_code'  => $order['order_code'],
                'gateway_ref' => $gatewayRef,
                'status'      => 'paid',
                'message'     => $ok ? 'Webhook diterima: Pembayaran terverifikasi, E-Ticket (QR Code) & Email Notifikasi diterbitkan.' : 'Pesanan sudah diproses sebelumnya.',
            ]);
        }

        if (in_array($status, ['EXPIRED', 'FAILED', 'CANCELLED'], true)) {
            $service->cancelOrderAndRestoreQuota((int) $order['id'], null, "Callback Payment Gateway: {$status}");
            return $this->response->setJSON([
                'ok'         => true,
                'order_code' => $order['order_code'],
                'status'     => 'cancelled',
                'message'    => 'Pesanan dibatalkan berdasarkan callback Payment Gateway.',
            ]);
        }

        return $this->response->setStatusCode(400)->setJSON([
            'ok'      => false,
            'message' => 'Status callback tidak dikenali.',
        ]);
    }
}
