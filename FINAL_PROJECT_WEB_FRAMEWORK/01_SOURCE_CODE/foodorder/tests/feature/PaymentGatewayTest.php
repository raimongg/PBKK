<?php

namespace Tests\Feature;

use App\Database\Seeds\FoodOrderSeeder;
use App\Libraries\MidtransService;
use App\Models\OrderModel;
use App\Models\ReservationModel;
use CodeIgniter\Config\Factories;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;
use Config\Midtrans as MidtransConfig;

final class PaymentGatewayTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $migrate     = true;
    protected $migrateOnce = false;
    protected $refresh     = true;
    protected $namespace   = 'App';
    protected $seed        = FoodOrderSeeder::class;

    private function customerSession(): array
    {
        return [
            'isLoggedIn' => true,
            'user_id'    => 4,
            'user_nama'  => 'Siti Rahmawati',
            'user_email' => 'siti@foodorder.id',
            'user_role'  => 'customer',
        ];
    }

    private function postWithCsrf(string $uri, array $params = [], ?array $session = null)
    {
        $security             = service('security');
        $tokenName            = $security->getTokenName();
        $hash                 = $security->getHash();
        $cookieName           = config('Security')->cookieName;
        $_COOKIE[$cookieName] = $hash;
        $params[$tokenName]   = $hash;

        if ($session !== null) {
            return $this->withSession($session)->post($uri, $params);
        }

        return $this->post($uri, $params);
    }

    public function testEnabledPaymentsMappingAndOrderPayloadBalance(): void
    {
        $this->assertSame(['other_qris'], MidtransService::enabledPaymentsForMethod('qris'));
        $this->assertContains('bca_va', MidtransService::enabledPaymentsForMethod('transfer'));
        $this->assertContains('echannel', MidtransService::enabledPaymentsForMethod('transfer'));
        $this->assertContains('gopay', MidtransService::enabledPaymentsForMethod('ewallet'));
        $this->assertContains('shopeepay', MidtransService::enabledPaymentsForMethod('ewallet'));
        $this->assertSame([], MidtransService::enabledPaymentsForMethod('tunai'));

        $this->assertTrue(MidtransService::isOnlineMethod('qris'));
        $this->assertTrue(MidtransService::isOnlineMethod('transfer'));
        $this->assertTrue(MidtransService::isOnlineMethod('ewallet'));
        $this->assertFalse(MidtransService::isOnlineMethod('tunai'));

        $cfg             = new MidtransConfig();
        $cfg->serverKey  = 'SB-Mid-server-TestKey123';
        $cfg->clientKey  = 'SB-Mid-client-TestKey123';
        $service         = new MidtransService($cfg);

        $order = [
            'id'                => 6,
            'kode_pesanan'      => 'FO-20261209-0006',
            'metode_pembayaran' => 'qris',
            'total_harga'       => 82000,
            'ongkir'            => 10000,
            'diskon'            => 10000,
            'voucher_code'      => 'GRATISONGKIR',
        ];
        $items = [
            [
                'menu_id'            => 12,
                'nama_menu_snapshot' => 'Paket Kenyang Berdua',
                'harga_satuan'       => 82000,
                'qty'                => 1,
            ],
        ];
        $customer = [
            'nama'  => 'Siti Rahmawati',
            'email' => 'siti@foodorder.id',
            'no_hp' => '081298765432',
        ];

        $payload = $service->buildOrderPayload($order, $items, $customer, 'FO-20261209-0006');
        $this->assertSame(82000, $payload['transaction_details']['gross_amount']);
        $this->assertSame(['other_qris'], $payload['enabled_payments']);

        $sumItems = 0;
        foreach ($payload['item_details'] as $it) {
            $sumItems += ($it['price'] * $it['quantity']);
        }
        $this->assertSame($payload['transaction_details']['gross_amount'], $sumItems);
    }

    public function testSwitchOrderToCashAndWebhookNotificationForOrderAndBooking(): void
    {
        // Inject konfigurasi Midtrans dummy untuk test verifikasi signature SHA-512
        $cfg               = new MidtransConfig();
        $cfg->serverKey    = 'SB-Mid-server-UnitTestSecret';
        $cfg->clientKey    = 'SB-Mid-client-UnitTestSecret';
        $cfg->isProduction = false;
        Factories::injectMock('config', MidtransConfig::class, $cfg);

        // 1. Order #6 (Siti, status belum_bayar, qris) ubah metode ke Tunai
        $switchRes = $this->withHeaders(['X-Requested-With' => 'XMLHttpRequest', 'Accept' => 'application/json'])
            ->postWithCsrf('/payment/order/6/token', ['metode_pembayaran' => 'tunai'], $this->customerSession());
        $switchRes->assertOK();
        $switchJson = json_decode((string) $switchRes->getJSON(), true);
        $this->assertTrue($switchJson['ok']);
        $this->assertTrue($switchJson['isCash']);
        $this->assertSame('tunai', (new OrderModel())->find(6)['metode_pembayaran']);

        // 2. Webhook Midtrans dengan signature salah wajib ditolak (403)
        $badWebhook = $this->withBodyFormat('json')->post('/payment/midtrans/notification', [
            'order_id'           => 'FO-20261209-0006',
            'status_code'        => '200',
            'gross_amount'       => '82000.00',
            'transaction_status' => 'settlement',
            'payment_type'       => 'qris',
            'signature_key'      => 'invalid-signature',
        ]);
        $badWebhook->assertStatus(403);

        // 3. Webhook Midtrans valid (settlement QRIS) untuk Order #6 -> otomatis LUNAS
        $orderSig = hash('sha512', 'FO-20261209-0006' . '200' . '82000.00' . $cfg->serverKey);
        $okOrderHook = $this->withBodyFormat('json')->post('/payment/midtrans/notification', [
            'order_id'           => 'FO-20261209-0006',
            'status_code'        => '200',
            'gross_amount'       => '82000.00',
            'transaction_status' => 'settlement',
            'payment_type'       => 'qris',
            'signature_key'      => $orderSig,
        ]);
        $okOrderHook->assertOK();

        $paidOrder = (new OrderModel())->find(6);
        $this->assertSame('lunas', $paidOrder['status_pembayaran']);
        $this->assertSame('qris', $paidOrder['payment_type']);
        $this->assertSame('settlement', $paidOrder['payment_status_detail']);
        $this->assertNotEmpty($paidOrder['paid_at']);

        // 4. Webhook Midtrans valid (settlement Bank Transfer VA) untuk Booking DP #2 -> otomatis LUNAS
        $resModel   = new ReservationModel();
        $booking2   = $resModel->find(2);
        $this->assertNotNull($booking2);
        $bookingSig = hash('sha512', $booking2['kode_booking'] . '200' . '150000.00' . $cfg->serverKey);
        $okBookingHook = $this->withBodyFormat('json')->post('/payment/midtrans/notification', [
            'order_id'           => $booking2['kode_booking'],
            'status_code'        => '200',
            'gross_amount'       => '150000.00',
            'transaction_status' => 'settlement',
            'payment_type'       => 'bank_transfer',
            'signature_key'      => $bookingSig,
        ]);
        $okBookingHook->assertOK();

        $paidBooking = $resModel->find(2);
        $this->assertSame('lunas', $paidBooking['status_dp']);
        $this->assertSame('bank_transfer', $paidBooking['payment_type']);
        $this->assertNotEmpty($paidBooking['paid_at']);
    }

    public function testDemoModeOrderAndBookingPaymentsWorkForAllChannels(): void
    {
        // Konfigurasi default Mode Demo (key kosong, demoMode = true)
        $cfg            = new MidtransConfig();
        $cfg->serverKey = '';
        $cfg->clientKey = '';
        $cfg->demoMode  = true;
        Factories::injectMock('config', MidtransConfig::class, $cfg);

        // 1. Order #6 (QRIS) meminta token -> mengembalikan payload Demo Gateway lengkap dengan QRIS payload
        $tokenRes = $this->withHeaders(['X-Requested-With' => 'XMLHttpRequest', 'Accept' => 'application/json'])
            ->postWithCsrf('/payment/order/6/token', [], $this->customerSession());
        $tokenRes->assertOK();
        $tokenJson = json_decode((string) $tokenRes->getJSON(), true);
        $this->assertTrue($tokenJson['ok']);
        $this->assertTrue($tokenJson['demo']);
        $this->assertSame('qris', $tokenJson['payment']['method']);
        $this->assertStringContainsString('MANGANREK FOODORDER', $tokenJson['payment']['qrisPayload']);

        // 2. Simulasi bayar Order #6 via BCA Virtual Account -> status LUNAS + metode otomatis tersinkron ke transfer/bca_va
        $payRes = $this->withHeaders(['X-Requested-With' => 'XMLHttpRequest', 'Accept' => 'application/json'])
            ->postWithCsrf('/payment/order/6/demo-pay', ['channel' => 'bca_va'], $this->customerSession());
        $payRes->assertOK();
        $payJson = json_decode((string) $payRes->getJSON(), true);
        $this->assertTrue($payJson['ok']);
        $this->assertTrue($payJson['paid']);

        $updatedOrder = (new OrderModel())->find(6);
        $this->assertSame('lunas', $updatedOrder['status_pembayaran']);
        $this->assertSame('transfer', $updatedOrder['metode_pembayaran']);
        $this->assertSame('bca_va', $updatedOrder['payment_type']);
        $this->assertSame('settlement', $updatedOrder['payment_status_detail']);
        $this->assertNotEmpty($updatedOrder['paid_at']);

        // 3. Simulasi bayar DP Booking #2 via E-Wallet (GoPay) -> status_dp LUNAS + metode tersinkron ke ewallet/gopay
        $bkTokenRes = $this->withHeaders(['X-Requested-With' => 'XMLHttpRequest', 'Accept' => 'application/json'])
            ->postWithCsrf('/payment/booking/2/token', [], $this->customerSession());
        $bkTokenRes->assertOK();
        $bkTokenJson = json_decode((string) $bkTokenRes->getJSON(), true);
        $this->assertTrue($bkTokenJson['ok']);
        $this->assertTrue($bkTokenJson['demo']);

        $bkPayRes = $this->withHeaders(['X-Requested-With' => 'XMLHttpRequest', 'Accept' => 'application/json'])
            ->postWithCsrf('/payment/booking/2/demo-pay', ['channel' => 'gopay'], $this->customerSession());
        $bkPayRes->assertOK();

        $updatedBooking = (new ReservationModel())->find(2);
        $this->assertSame('lunas', $updatedBooking['status_dp']);
        $this->assertSame('ewallet', $updatedBooking['metode_dp']);
        $this->assertSame('gopay', $updatedBooking['payment_type']);
        $this->assertNotEmpty($updatedBooking['paid_at']);
    }
}
