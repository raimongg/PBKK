<?php

namespace App\Libraries;

use Config\Midtrans as MidtransConfig;
use Config\Services;

class MidtransService
{
    private MidtransConfig $config;

    public function __construct(?MidtransConfig $config = null)
    {
        $this->config = $config ?? config(MidtransConfig::class);
    }

    public function getConfig(): MidtransConfig
    {
        return $this->config;
    }

    public function isConfigured(): bool
    {
        return $this->config->isConfigured();
    }

    /**
     * Apakah metode pembayaran ini diproses melalui Midtrans Payment Gateway.
     */
    public static function isOnlineMethod(string $method): bool
    {
        return in_array($method, ['qris', 'transfer', 'ewallet'], true);
    }

    /**
     * Pemetaan metode pembayaran aplikasi ke daftar channel Midtrans Snap.
     *
     * @return list<string>
     */
    public static function enabledPaymentsForMethod(string $method): array
    {
        return match ($method) {
            'qris'     => ['other_qris'],
            'transfer' => ['bca_va', 'bni_va', 'bri_va', 'echannel', 'permata_va', 'cimb_va', 'other_va'],
            'ewallet'  => ['gopay', 'shopeepay', 'dana', 'ovo'],
            default    => [],
        };
    }

    /**
     * Channel cadangan jika channel spesifik (mis. other_qris) belum diaktifkan di Dashboard Midtrans.
     *
     * @return list<string>
     */
    public static function fallbackPaymentsForMethod(string $method): array
    {
        return match ($method) {
            'qris'     => ['other_qris', 'gopay', 'shopeepay'],
            'transfer' => ['bank_transfer', 'echannel', 'permata_va'],
            'ewallet'  => ['gopay', 'shopeepay'],
            default    => [],
        };
    }

    /**
     * Membuat order_id unik untuk Midtrans (memungkinkan retry jika transaksi sebelumnya expired/gagal).
     */
    public static function generateMidtransOrderId(string $baseCode, bool $withRetrySuffix = false): string
    {
        $clean = preg_replace('/[^A-Za-z0-9\-_]/', '', $baseCode) ?: 'TXN';
        if (! $withRetrySuffix) {
            return substr($clean, 0, 50);
        }

        return substr($clean, 0, 36) . '-R' . substr((string) time(), -6);
    }

    /**
     * Susun payload transaksi Midtrans Snap untuk Pesanan Makanan (Order).
     */
    public function buildOrderPayload(array $order, array $items, array $customer, string $midtransOrderId): array
    {
        $grossAmount = (int) round((float) ($order['total_harga'] ?? 0));
        $itemDetails = [];
        $itemsTotal  = 0;

        foreach ($items as $idx => $item) {
            $qty   = max(1, (int) ($item['qty'] ?? 1));
            $price = (int) round((float) ($item['harga_satuan'] ?? 0));
            $name  = mb_substr((string) ($item['nama_menu_snapshot'] ?? 'Menu'), 0, 50);

            $itemDetails[] = [
                'id'       => 'MENU-' . (int) ($item['menu_id'] ?? ($idx + 1)),
                'price'    => $price,
                'quantity' => $qty,
                'name'     => $name,
            ];
            $itemsTotal += ($price * $qty);
        }

        $ongkir = (int) round((float) ($order['ongkir'] ?? 0));
        if ($ongkir > 0) {
            $itemDetails[] = [
                'id'       => 'ONGKIR',
                'price'    => $ongkir,
                'quantity' => 1,
                'name'     => 'Ongkos Kirim',
            ];
            $itemsTotal += $ongkir;
        }

        $diskon = (int) round((float) ($order['diskon'] ?? 0));
        if ($diskon > 0) {
            $voucherLabel = ! empty($order['voucher_code']) ? 'Diskon (' . $order['voucher_code'] . ')' : 'Diskon Voucher';
            $itemDetails[] = [
                'id'       => 'DISKON',
                'price'    => -$diskon,
                'quantity' => 1,
                'name'     => mb_substr($voucherLabel, 0, 50),
            ];
            $itemsTotal -= $diskon;
        }

        // Pastikan total item_details sama persis dengan gross_amount (syarat wajib Midtrans Snap)
        $diff = $grossAmount - $itemsTotal;
        if ($diff !== 0 && $grossAmount > 0) {
            $itemDetails[] = [
                'id'       => 'ADJUST',
                'price'    => $diff,
                'quantity' => 1,
                'name'     => 'Penyesuaian Pembulatan',
            ];
        }

        $method          = (string) ($order['metode_pembayaran'] ?? 'qris');
        $enabledPayments = self::enabledPaymentsForMethod($method);

        $payload = [
            'transaction_details' => [
                'order_id'     => $midtransOrderId,
                'gross_amount' => max(1, $grossAmount),
            ],
            'customer_details' => [
                'first_name' => mb_substr((string) ($customer['nama'] ?? 'Customer'), 0, 50),
                'email'      => (string) ($customer['email'] ?? 'customer@foodorder.id'),
                'phone'      => (string) ($customer['no_hp'] ?? ''),
            ],
            'callbacks' => [
                'finish' => site_url('orders/' . (int) $order['id']),
            ],
            'expiry' => [
                'unit'     => 'minutes',
                'duration' => 60,
            ],
        ];

        if (! empty($itemDetails) && $grossAmount > 0) {
            $payload['item_details'] = $itemDetails;
        }

        if (! empty($enabledPayments)) {
            $payload['enabled_payments'] = $enabledPayments;
        }

        if ($this->config->is3ds) {
            $payload['credit_card'] = ['secure' => true];
        }

        return $payload;
    }

    /**
     * Susun payload transaksi Midtrans Snap untuk DP Booking Tempat (Reservation).
     */
    public function buildReservationPayload(array $reservation, string $midtransOrderId): array
    {
        $dpNominal       = max(1, (int) round((float) ($reservation['dp_nominal'] ?? 50000)));
        $method          = (string) ($reservation['metode_dp'] ?? 'qris');
        $enabledPayments = self::enabledPaymentsForMethod($method);

        $areaLabel = function_exists('booking_area_label')
            ? booking_area_label((string) ($reservation['area_tempat'] ?? 'indoor'))
            : (string) ($reservation['area_tempat'] ?? 'Indoor');

        $payload = [
            'transaction_details' => [
                'order_id'     => $midtransOrderId,
                'gross_amount' => $dpNominal,
            ],
            'item_details' => [
                [
                    'id'       => 'DP-' . (int) ($reservation['id'] ?? 0),
                    'price'    => $dpNominal,
                    'quantity' => 1,
                    'name'     => mb_substr('DP Booking ' . $areaLabel . ' (' . ($reservation['kode_booking'] ?? '') . ')', 0, 50),
                ],
            ],
            'customer_details' => [
                'first_name' => mb_substr((string) ($reservation['nama_pemesan'] ?? 'Tamu ManganRek'), 0, 50),
                'email'      => ! empty($reservation['email']) ? (string) $reservation['email'] : 'guest@foodorder.id',
                'phone'      => (string) ($reservation['no_hp'] ?? ''),
            ],
            'callbacks' => [
                'finish' => site_url('booking?code=' . urlencode((string) ($reservation['kode_booking'] ?? ''))),
            ],
            'expiry' => [
                'unit'     => 'minutes',
                'duration' => 60,
            ],
        ];

        if (! empty($enabledPayments)) {
            $payload['enabled_payments'] = $enabledPayments;
        }

        return $payload;
    }

    /**
     * Request Snap Token ke Midtrans Snap API.
     *
     * @return array{ok: bool, token: ?string, redirect_url: ?string, error: ?string, status_code: int}
     */
    public function createSnapTransaction(array $payload, ?string $method = null): array
    {
        if (! $this->isConfigured()) {
            return [
                'ok'           => false,
                'token'        => null,
                'redirect_url' => null,
                'error'        => 'Midtrans Server Key / Client Key belum dikonfigurasi di file .env.',
                'status_code'  => 0,
            ];
        }

        $result = $this->sendSnapRequest($payload);
        if ($result['ok']) {
            return $result;
        }

        // Jika channel spesifik ditolak oleh pengaturan dashboard Midtrans, coba fallback channel
        $errLower = strtolower((string) ($result['error'] ?? ''));
        $isChannelError = str_contains($errLower, 'enabled_payments')
            || str_contains($errLower, 'payment channel')
            || str_contains($errLower, 'not activated')
            || str_contains($errLower, 'no payment');

        if ($isChannelError && isset($payload['enabled_payments'])) {
            if ($method !== null) {
                $fallback = self::fallbackPaymentsForMethod($method);
                if (! empty($fallback) && $fallback !== $payload['enabled_payments']) {
                    $retryPayload                     = $payload;
                    $retryPayload['enabled_payments'] = $fallback;
                    $retryResult                      = $this->sendSnapRequest($retryPayload);
                    if ($retryResult['ok']) {
                        return $retryResult;
                    }
                }
            }

            // Fallback terakhir: biarkan Midtrans menampilkan semua channel aktif di akun merchant
            $openPayload = $payload;
            unset($openPayload['enabled_payments']);
            return $this->sendSnapRequest($openPayload);
        }

        return $result;
    }

    /**
     * Cek status transaksi langsung ke Midtrans Core API v2.
     * Sangat berguna untuk sinkronisasi status di localhost maupun tombol "Cek Status Pembayaran".
     *
     * @return array{ok: bool, data: ?array, error: ?string, status_code: int}
     */
    public function getTransactionStatus(string $midtransOrderId): array
    {
        if (! $this->isConfigured()) {
            return [
                'ok'          => false,
                'data'        => null,
                'error'       => 'Midtrans belum dikonfigurasi di file .env.',
                'status_code' => 0,
            ];
        }

        $url = $this->config->getCoreApiBaseUrl() . '/' . rawurlencode($midtransOrderId) . '/status';

        try {
            $client   = Services::curlrequest(['timeout' => 15, 'http_errors' => false]);
            $response = $client->get($url, [
                'headers' => [
                    'Accept'        => 'application/json',
                    'Authorization' => 'Basic ' . base64_encode($this->config->serverKey . ':'),
                ],
            ]);

            $statusCode = $response->getStatusCode();
            $body       = json_decode((string) $response->getBody(), true);

            if (! is_array($body)) {
                return [
                    'ok'          => false,
                    'data'        => null,
                    'error'       => 'Respons Midtrans tidak valid.',
                    'status_code' => $statusCode,
                ];
            }

            if ($statusCode >= 200 && $statusCode < 300 && ($body['status_code'] ?? '') !== '404') {
                return [
                    'ok'          => true,
                    'data'        => $body,
                    'error'       => null,
                    'status_code' => $statusCode,
                ];
            }

            $msg = $body['status_message'] ?? 'Transaksi belum ditemukan di Midtrans (silakan buka popup pembayaran terlebih dahulu).';
            return [
                'ok'          => false,
                'data'        => $body,
                'error'       => (string) $msg,
                'status_code' => $statusCode,
            ];
        } catch (\Throwable $e) {
            log_message('error', 'Midtrans status check error: {msg}', ['msg' => $e->getMessage()]);
            return [
                'ok'          => false,
                'data'        => null,
                'error'       => 'Gagal menghubungi server Midtrans: ' . $e->getMessage(),
                'status_code' => 0,
            ];
        }
    }

    /**
     * Verifikasi signature_key SHA-512 pada Webhook Notification Midtrans.
     */
    public function verifySignature(string $orderId, string $statusCode, string $grossAmount, string $signatureKey): bool
    {
        $serverKey = trim($this->config->serverKey);
        if ($serverKey === '' || $signatureKey === '') {
            return false;
        }

        $expected = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);
        return hash_equals($expected, $signatureKey);
    }

    /**
     * Konversi status Midtrans menjadi status pembayaran aplikasi: 'lunas', 'belum_bayar', atau 'gagal'.
     */
    public static function mapTransactionStatus(string $transactionStatus, ?string $fraudStatus = null): string
    {
        $tx    = strtolower(trim($transactionStatus));
        $fraud = strtolower(trim((string) $fraudStatus));

        if ($tx === 'settlement') {
            return 'lunas';
        }

        if ($tx === 'capture') {
            return ($fraud === '' || $fraud === 'accept') ? 'lunas' : 'belum_bayar';
        }

        if (in_array($tx, ['deny', 'cancel', 'expire', 'failure'], true)) {
            return 'gagal';
        }

        return 'belum_bayar';
    }

    /**
     * @return array{ok: bool, token: ?string, redirect_url: ?string, error: ?string, status_code: int}
     */
    private function sendSnapRequest(array $payload): array
    {
        try {
            $client   = Services::curlrequest(['timeout' => 20, 'http_errors' => false]);
            $response = $client->post($this->config->getSnapApiUrl(), [
                'headers' => [
                    'Accept'        => 'application/json',
                    'Content-Type'  => 'application/json',
                    'Authorization' => 'Basic ' . base64_encode($this->config->serverKey . ':'),
                ],
                'body' => json_encode($payload, JSON_UNESCAPED_SLASHES),
            ]);

            $statusCode = $response->getStatusCode();
            $body       = json_decode((string) $response->getBody(), true);

            if ($statusCode >= 200 && $statusCode < 300 && is_array($body) && ! empty($body['token'])) {
                return [
                    'ok'           => true,
                    'token'        => (string) $body['token'],
                    'redirect_url' => (string) ($body['redirect_url'] ?? ''),
                    'error'        => null,
                    'status_code'  => $statusCode,
                ];
            }

            $errMsg = 'Gagal membuat transaksi Midtrans.';
            if (is_array($body)) {
                if (! empty($body['error_messages']) && is_array($body['error_messages'])) {
                    $errMsg = implode('; ', $body['error_messages']);
                } elseif (! empty($body['status_message'])) {
                    $errMsg = (string) $body['status_message'];
                }
            }

            log_message('error', 'Midtrans Snap API error ({code}): {msg}', [
                'code' => $statusCode,
                'msg'  => $errMsg,
            ]);

            return [
                'ok'           => false,
                'token'        => null,
                'redirect_url' => null,
                'error'        => $errMsg,
                'status_code'  => $statusCode,
            ];
        } catch (\Throwable $e) {
            log_message('error', 'Midtrans Snap exception: {msg}', ['msg' => $e->getMessage()]);
            return [
                'ok'           => false,
                'token'        => null,
                'redirect_url' => null,
                'error'        => 'Gagal terhubung ke Midtrans: ' . $e->getMessage(),
                'status_code'  => 0,
            ];
        }
    }
}
