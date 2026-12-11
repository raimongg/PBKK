<?php

namespace Tests\Feature;

use App\Models\AddressModel;
use App\Models\CartItemModel;
use App\Models\CartModel;
use App\Models\CategoryModel;
use App\Models\OrderModel;
use App\Models\ProductModel;
use App\Models\StockMovementModel;
use App\Models\UserModel;
use App\Services\OrderService;
use App\Services\StoreSettingService;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

final class Week12StoreStockOrderTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $migrate     = true;
    protected $migrateOnce = false;
    protected $refresh     = true;
    protected $namespace   = 'App';

    private array $admin;
    private array $operator;
    private array $customer;
    private array $otherCustomer;
    private int $activeCategoryId;
    private int $inactiveCategoryId;
    private int $productId;
    private int $addressId;

    protected function setUp(): void
    {
        parent::setUp();
        StoreSettingService::clearCache();

        $userModel   = new UserModel();
        $this->admin = (array) $userModel->find((int) $userModel->insert([
            'name'          => 'Admin Toko',
            'email'         => 'admin.w12@shopease.test',
            'password_hash' => password_hash('Admin123!', PASSWORD_DEFAULT),
            'role'          => 'admin',
            'phone'         => '0811001201',
            'is_active'     => 1,
        ], true));

        $this->operator = (array) $userModel->find((int) $userModel->insert([
            'name'          => 'Operator Gudang',
            'email'         => 'operator.w12@shopease.test',
            'password_hash' => password_hash('Operator123!', PASSWORD_DEFAULT),
            'role'          => 'operator',
            'phone'         => '0811001202',
            'is_active'     => 1,
        ], true));

        $this->customer = (array) $userModel->find((int) $userModel->insert([
            'name'          => 'Budi Pembeli',
            'email'         => 'budi.w12@shopease.test',
            'password_hash' => password_hash('Customer123!', PASSWORD_DEFAULT),
            'role'          => 'customer',
            'phone'         => '0812001203',
            'is_active'     => 1,
        ], true));

        $this->otherCustomer = (array) $userModel->find((int) $userModel->insert([
            'name'          => 'Siti Pembeli Lain',
            'email'         => 'siti.w12@shopease.test',
            'password_hash' => password_hash('Customer123!', PASSWORD_DEFAULT),
            'role'          => 'customer',
            'phone'         => '0812001204',
            'is_active'     => 1,
        ], true));

        $catModel                 = new CategoryModel();
        $this->activeCategoryId   = (int) $catModel->insert([
            'name'        => 'Elektronik Aktif',
            'slug'        => 'elektronik-aktif',
            'description' => 'Perangkat kerja modern',
            'is_active'   => 1,
        ], true);
        $this->inactiveCategoryId = (int) $catModel->insert([
            'name'        => 'Arsip Lama',
            'slug'        => 'arsip-lama',
            'description' => 'Kategori nonaktif',
            'is_active'   => 0,
        ], true);

        $this->productId = (int) (new ProductModel())->insert([
            'category_id' => $this->activeCategoryId,
            'name'        => 'Keyboard Mekanikal Pro',
            'slug'        => 'keyboard-mekanikal-pro',
            'description' => 'Keyboard wireless low-profile',
            'price'       => 500000,
            'stock'       => 12,
            'status'      => 'active',
        ], true);

        $this->addressId = (int) (new AddressModel())->insert([
            'user_id'        => $this->customer['id'],
            'label'          => 'Rumah',
            'recipient_name' => 'Budi Pembeli',
            'phone'          => '0812001203',
            'address'        => 'Jl. ITS Raya No. 12',
            'city'           => 'Surabaya',
            'province'       => 'Jawa Timur',
            'postal_code'    => '60111',
            'is_default'     => 1,
        ], true);
    }

    public function testAdminCanUpdateStoreSettingsAndDynamicShippingAppliesToCheckout(): void
    {
        $page = $this->withSession($this->sessionFor($this->admin))->get('/admin/settings');
        $page->assertOK();
        $page->assertSee('Pengaturan Toko');

        $update = $this->withSession($this->sessionFor($this->admin))->post('/admin/settings/update', [
            csrf_token()            => csrf_hash(),
            'store_name'            => 'ShopEase Nusantara',
            'store_tagline'         => 'Belanja harian berkualitas',
            'store_email'           => 'cs@shopease.id',
            'store_phone'           => '031-555-9000',
            'store_address'         => 'Jl. Teknik Informatika No. 1, Surabaya',
            'low_stock_threshold'   => '15',
            'shipping_hemat'        => '12000',
            'shipping_reguler'      => '22000',
            'shipping_ekspres'      => '45000',
            'bank_primary_name'     => 'Bank BCA',
            'bank_primary_number'   => '9999-888-777',
            'bank_primary_holder'   => 'PT ShopEase Nusantara',
            'bank_secondary_name'   => 'Bank BNI',
            'bank_secondary_number' => '1111-222-333',
            'bank_secondary_holder' => 'PT ShopEase Nusantara',
        ]);
        $update->assertRedirectTo(base_url('/admin/settings'));

        $svc = new StoreSettingService();
        $this->assertSame('ShopEase Nusantara', $svc->get('store_name'));
        $this->assertSame(15, $svc->getLowStockThreshold());
        $this->assertSame(22000.0, $svc->getShippingOptions()['reguler']['cost']);

        // Checkout memakai tarif ongkir dinamis terbaru (Rp 22.000)
        $orderId = $this->checkoutForCustomer(1, 'reguler');
        $order   = (new OrderModel())->find($orderId);

        $this->assertEquals(22000.0, (float) $order['shipping_cost']);
        $this->assertEquals(522000.0, (float) $order['total']);
    }

    public function testCustomerAndOperatorReceive403OnSettingsAndStockPages(): void
    {
        foreach ([$this->customer, $this->operator] as $actor) {
            $this->withSession($this->sessionFor($actor))
                ->get('/admin/settings')
                ->assertStatus(403);

            $this->withSession($this->sessionFor($actor))
                ->get('/admin/stock')
                ->assertStatus(403);
        }
    }

    public function testCategoryFilterByStatusShowsCorrectRows(): void
    {
        $activeRes = $this->withSession($this->sessionFor($this->admin))
            ->get('/admin/categories?status=active');
        $activeRes->assertOK();
        $activeRes->assertSee('Elektronik Aktif');
        $activeRes->assertDontSee('Arsip Lama');

        $inactiveRes = $this->withSession($this->sessionFor($this->admin))
            ->get('/admin/categories?status=inactive');
        $inactiveRes->assertOK();
        $inactiveRes->assertSee('Arsip Lama');
        $inactiveRes->assertDontSee('Elektronik Aktif');
    }

    public function testAdminStockAdjustmentsUpdateStockAndRecordAuditMovements(): void
    {
        $stockPage = $this->withSession($this->sessionFor($this->admin))->get('/admin/stock');
        $stockPage->assertOK();
        $stockPage->assertSee('Keyboard Mekanikal Pro');

        // 1. Restock (+8): 12 -> 20
        $resIn = $this->withSession($this->sessionFor($this->admin))
            ->post('/admin/stock/' . $this->productId . '/adjust', [
                csrf_token()    => csrf_hash(),
                'movement_type' => 'in',
                'quantity'      => '8',
                'note'          => 'Restock batch supplier',
            ]);
        $resIn->assertRedirectTo(base_url('/admin/stock'));
        $this->assertSame(20, (int) (new ProductModel())->find($this->productId)['stock']);

        // 2. Pengurangan manual (-5): 20 -> 15
        $resOut = $this->withSession($this->sessionFor($this->admin))
            ->post('/admin/stock/' . $this->productId . '/adjust', [
                csrf_token()    => csrf_hash(),
                'movement_type' => 'out',
                'quantity'      => '5',
                'note'          => 'Barang rusak kemasan',
            ]);
        $resOut->assertRedirectTo(base_url('/admin/stock'));
        $this->assertSame(15, (int) (new ProductModel())->find($this->productId)['stock']);

        // 3. Pengurangan melebihi stok ditolak (tetap 15)
        $resOver = $this->withSession($this->sessionFor($this->admin))
            ->post('/admin/stock/' . $this->productId . '/adjust', [
                csrf_token()    => csrf_hash(),
                'movement_type' => 'out',
                'quantity'      => '99',
                'note'          => 'Tidak valid',
            ]);
        $resOver->assertRedirectTo(base_url('/admin/stock'));
        $this->assertSame(15, (int) (new ProductModel())->find($this->productId)['stock']);

        // 4. Stok opname (= 9): 15 -> 9
        $resAdj = $this->withSession($this->sessionFor($this->admin))
            ->post('/admin/stock/' . $this->productId . '/adjust', [
                csrf_token()    => csrf_hash(),
                'movement_type' => 'adjustment',
                'quantity'      => '9',
                'note'          => 'Opname bulanan',
            ]);
        $resAdj->assertRedirectTo(base_url('/admin/stock'));
        $this->assertSame(9, (int) (new ProductModel())->find($this->productId)['stock']);

        $movements = (new StockMovementModel())
            ->where('product_id', $this->productId)
            ->orderBy('id', 'ASC')
            ->findAll();

        $this->assertCount(3, $movements);
        $this->assertSame('in', $movements[0]['movement_type']);
        $this->assertSame(8, (int) $movements[0]['quantity_change']);
        $this->assertSame('out', $movements[1]['movement_type']);
        $this->assertSame(-5, (int) $movements[1]['quantity_change']);
        $this->assertSame('adjustment', $movements[2]['movement_type']);
        $this->assertSame(-6, (int) $movements[2]['quantity_change']);
    }

    public function testCheckoutAndCancellationAutomaticallyLogStockMovements(): void
    {
        $orderId = $this->checkoutForCustomer(3, 'hemat');
        $this->assertSame(9, (int) (new ProductModel())->find($this->productId)['stock']);

        $outLog = (new StockMovementModel())
            ->where('product_id', $this->productId)
            ->where('order_id', $orderId)
            ->where('movement_type', 'out')
            ->first();
        $this->assertNotNull($outLog);
        $this->assertSame(-3, (int) $outLog['quantity_change']);
        $this->assertSame(12, (int) $outLog['stock_before']);
        $this->assertSame(9, (int) $outLog['stock_after']);

        // Batalkan pesanan -> stok kembali 12 dan tercatat 'return'
        $cancel = (new OrderService())->cancelUnpaidByCustomer($orderId, (int) $this->customer['id']);
        $this->assertTrue($cancel['ok']);
        $this->assertSame(12, (int) (new ProductModel())->find($this->productId)['stock']);

        $returnLog = (new StockMovementModel())
            ->where('product_id', $this->productId)
            ->where('order_id', $orderId)
            ->where('movement_type', 'return')
            ->first();
        $this->assertNotNull($returnLog);
        $this->assertSame(3, (int) $returnLog['quantity_change']);
        $this->assertSame(9, (int) $returnLog['stock_before']);
        $this->assertSame(12, (int) $returnLog['stock_after']);
    }

    public function testCustomerOrderHistoryFiltersAndInvoiceRbacWork(): void
    {
        $orderId = $this->checkoutForCustomer(1, 'reguler');
        $order   = (new OrderModel())->find($orderId);

        // Filter riwayat berdasarkan nomor pesanan & status
        $historyRes = $this->withSession($this->sessionFor($this->customer))
            ->get('/orders?q=' . urlencode((string) $order['order_number']) . '&status=pending_payment&payment_status=unpaid');
        $historyRes->assertOK();
        $historyRes->assertSee((string) $order['order_number']);
        $historyRes->assertSee('Invoice');

        // Pemilik pesanan dapat membuka halaman invoice
        $ownerInvoice = $this->withSession($this->sessionFor($this->customer))
            ->get('/orders/' . $orderId . '/invoice');
        $ownerInvoice->assertOK();
        $ownerInvoice->assertSee('INVOICE PESANAN');
        $ownerInvoice->assertSee((string) $order['order_number']);
        $ownerInvoice->assertSee('Keyboard Mekanikal Pro');

        // Customer lain ditolak 403
        $this->withSession($this->sessionFor($this->otherCustomer))
            ->get('/orders/' . $orderId . '/invoice')
            ->assertStatus(403);

        // Admin dan Operator dapat membuka invoice operasional
        $adminInvoice = $this->withSession($this->sessionFor($this->admin))
            ->get('/admin/orders/' . $orderId . '/invoice');
        $adminInvoice->assertOK();
        $adminInvoice->assertSee((string) $order['order_number']);

        $operatorInvoice = $this->withSession($this->sessionFor($this->operator))
            ->get('/admin/orders/' . $orderId . '/invoice');
        $operatorInvoice->assertOK();
        $operatorInvoice->assertSee((string) $order['order_number']);
    }

    private function checkoutForCustomer(int $qty, string $shippingService): int
    {
        $cartId = (int) (new CartModel())->insert(['user_id' => $this->customer['id']], true);
        (new CartItemModel())->insert([
            'cart_id'    => $cartId,
            'product_id' => $this->productId,
            'quantity'   => $qty,
        ]);

        $res = (new OrderService())->createOrderFromCart(
            (int) $this->customer['id'],
            $this->addressId,
            $shippingService,
            'Pesanan uji Week 12'
        );
        $this->assertTrue($res['ok'], $res['error'] ?? 'Checkout gagal');

        return (int) $res['order_id'];
    }

    /**
     * @return array<string, mixed>
     */
    private function sessionFor(array $user): array
    {
        return [
            'is_logged_in' => true,
            'user_id'      => (int) $user['id'],
            'user_name'    => (string) $user['name'],
            'user_email'   => (string) $user['email'],
            'user_role'    => (string) $user['role'],
        ];
    }
}
