<?php

namespace Tests\Feature;

use App\Models\AddressModel;
use App\Models\CartItemModel;
use App\Models\CartModel;
use App\Models\CategoryModel;
use App\Models\OrderItemModel;
use App\Models\OrderModel;
use App\Models\PaymentModel;
use App\Models\ProductModel;
use App\Models\ShipmentModel;
use App\Models\UserModel;
use App\Services\OrderService;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;

final class CheckoutAndOrderLifecycleTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $migrate     = true;
    protected $migrateOnce = false;
    protected $refresh     = true;
    protected $namespace   = 'App';

    private int $adminId;
    private int $operatorId;
    private int $customerId;
    private int $addressId;
    private int $categoryId;
    private int $productId;

    protected function setUp(): void
    {
        parent::setUp();

        $userModel = new UserModel();
        $this->adminId = (int) $userModel->insert([
            'name'          => 'Admin Test',
            'email'         => 'admin@test.local',
            'password_hash' => password_hash('Admin123!', PASSWORD_DEFAULT),
            'role'          => 'admin',
            'is_active'     => 1,
        ], true);

        $this->operatorId = (int) $userModel->insert([
            'name'          => 'Operator Test',
            'email'         => 'operator@test.local',
            'password_hash' => password_hash('Operator123!', PASSWORD_DEFAULT),
            'role'          => 'operator',
            'is_active'     => 1,
        ], true);

        $this->customerId = (int) $userModel->insert([
            'name'          => 'Customer Test',
            'email'         => 'customer@test.local',
            'password_hash' => password_hash('Customer123!', PASSWORD_DEFAULT),
            'role'          => 'customer',
            'is_active'     => 1,
        ], true);

        $this->addressId = (int) (new AddressModel())->insert([
            'user_id'        => $this->customerId,
            'recipient_name' => 'Customer Test',
            'phone'          => '081200000001',
            'address'        => 'Jl. Pengujian No. 1',
            'city'           => 'Surabaya',
            'province'       => 'Jawa Timur',
            'postal_code'    => '60111',
            'is_default'     => 1,
        ], true);

        $this->categoryId = (int) (new CategoryModel())->insert([
            'name'      => 'Elektronik',
            'slug'      => 'elektronik',
            'is_active' => 1,
        ], true);

        $this->productId = (int) (new ProductModel())->insert([
            'category_id' => $this->categoryId,
            'name'        => 'Mouse Wireless Pro',
            'slug'        => 'mouse-wireless-pro',
            'description' => 'Mouse presisi tinggi.',
            'price'       => 200000.00,
            'stock'       => 5,
            'status'      => 'active',
        ], true);
    }

    public function testCheckoutCreatesOrderWithPriceSnapshotAndDeductsStock(): void
    {
        $cart = (new CartModel())->getOrCreateForUser($this->customerId);
        (new CartItemModel())->insert([
            'cart_id'    => $cart['id'],
            'product_id' => $this->productId,
            'quantity'   => 2,
        ]);

        $service = new OrderService();
        $result  = $service->createOrderFromCart($this->customerId, $this->addressId, 'reguler', 'Packing rapi');

        $this->assertTrue($result['ok']);
        $orderId = $result['order_id'];

        $order = (new OrderModel())->find($orderId);
        $this->assertSame(400000.0, (float) $order['subtotal']);
        $this->assertSame(15000.0, (float) $order['shipping_cost']);
        $this->assertSame(415000.0, (float) $order['total']);
        $this->assertSame('pending_payment', $order['order_status']);

        // Stok berkurang dari 5 menjadi 3
        $productAfter = (new ProductModel())->find($this->productId);
        $this->assertSame(3, (int) $productAfter['stock']);

        // Keranjang dikosongkan
        $remainingCart = (new CartItemModel())->where('cart_id', $cart['id'])->countAllResults();
        $this->assertSame(0, $remainingCart);

        // Ubah harga & nama produk di katalog -> snapshot order_items tetap tidak berubah (BR-004 / AC-08)
        (new ProductModel())->update($this->productId, [
            'name'  => 'Mouse Wireless Pro V2',
            'price' => 350000.00,
        ]);

        $item = (new OrderItemModel())->where('order_id', $orderId)->first();
        $this->assertSame('Mouse Wireless Pro', $item['product_name']);
        $this->assertSame(200000.0, (float) $item['price']);
        $this->assertSame(400000.0, (float) $item['subtotal']);
    }

    public function testCheckoutRejectsInsufficientStockAndRollsBack(): void
    {
        $cart = (new CartModel())->getOrCreateForUser($this->customerId);
        (new CartItemModel())->insert([
            'cart_id'    => $cart['id'],
            'product_id' => $this->productId,
            'quantity'   => 10, // stok hanya 5
        ]);

        $result = (new OrderService())->createOrderFromCart($this->customerId, $this->addressId, 'reguler');

        $this->assertFalse($result['ok']);
        $this->assertStringContainsString('Stok tidak mencukupi', $result['error']);
        $this->assertSame(0, (new OrderModel())->countAllResults());
        $this->assertSame(5, (int) (new ProductModel())->find($this->productId)['stock']);
    }

    public function testCheckoutRejectsInactiveProduct(): void
    {
        (new ProductModel())->update($this->productId, ['status' => 'inactive']);
        $cart = (new CartModel())->getOrCreateForUser($this->customerId);
        (new CartItemModel())->insert([
            'cart_id'    => $cart['id'],
            'product_id' => $this->productId,
            'quantity'   => 1,
        ]);

        $result = (new OrderService())->createOrderFromCart($this->customerId, $this->addressId, 'reguler');

        $this->assertFalse($result['ok']);
        $this->assertSame(0, (new OrderModel())->countAllResults());
    }

    public function testFullPaymentVerificationAndFulfillmentLifecycle(): void
    {
        $cart = (new CartModel())->getOrCreateForUser($this->customerId);
        (new CartItemModel())->insert([
            'cart_id'    => $cart['id'],
            'product_id' => $this->productId,
            'quantity'   => 1,
        ]);

        $service = new OrderService();
        $created = $service->createOrderFromCart($this->customerId, $this->addressId, 'ekspres');
        $orderId = $created['order_id'];

        // 1. Customer upload bukti pembayaran
        $sub = $service->submitPaymentProof($orderId, $this->customerId, 'proof_1.png', 'Transfer Bank BCA');
        $this->assertTrue($sub['ok']);
        $this->assertSame('waiting_verification', (new OrderModel())->find($orderId)['order_status']);
        $this->assertSame('submitted', (new PaymentModel())->where('order_id', $orderId)->first()['payment_status']);

        // 2. Admin menolak bukti pembayaran -> status pesanan kembali ke pending_payment
        $rej = $service->verifyPayment($orderId, $this->adminId, 'rejected', 'Nominal kurang');
        $this->assertTrue($rej['ok']);
        $this->assertSame('pending_payment', (new OrderModel())->find($orderId)['order_status']);
        $this->assertSame('rejected', (new PaymentModel())->where('order_id', $orderId)->first()['payment_status']);

        // 3. Operator tidak boleh memproses pesanan yang belum verified
        $blockedOp = $service->updateFulfillment($orderId, $this->operatorId, 'operator', 'shipped', 'JNE', 'RESI123', 'shipped');
        $this->assertFalse($blockedOp['ok']);

        // 4. Customer unggah ulang bukti pembayaran & Admin menyetujui
        $this->assertTrue($service->submitPaymentProof($orderId, $this->customerId, 'proof_2.png', 'Transfer Bank BCA')['ok']);
        $this->assertTrue($service->verifyPayment($orderId, $this->adminId, 'verified', 'Sesuai mutasi')['ok']);
        $this->assertSame('processing', (new OrderModel())->find($orderId)['order_status']);
        $this->assertSame('verified', (new PaymentModel())->where('order_id', $orderId)->first()['payment_status']);

        // 5. Operator mengisi kurir & nomor resi -> shipped (AC-12)
        $shipped = $service->updateFulfillment($orderId, $this->operatorId, 'operator', 'shipped', 'JNE', 'JNE998877', 'shipped', 'Paket dikirim');
        $this->assertTrue($shipped['ok']);
        $this->assertSame('shipped', (new OrderModel())->find($orderId)['order_status']);

        $shipment = (new ShipmentModel())->where('order_id', $orderId)->first();
        $this->assertSame('JNE', $shipment['courier']);
        $this->assertSame('JNE998877', $shipment['tracking_number']);
        $this->assertSame('shipped', $shipment['shipment_status']);

        // 6. Customer konfirmasi pesanan diterima -> completed
        $done = $service->confirmReceivedByCustomer($orderId, $this->customerId);
        $this->assertTrue($done['ok']);
        $this->assertSame('completed', (new OrderModel())->find($orderId)['order_status']);
        $this->assertSame('delivered', (new ShipmentModel())->where('order_id', $orderId)->first()['shipment_status']);
    }

    public function testCancelUnpaidOrderRestoresStock(): void
    {
        $cart = (new CartModel())->getOrCreateForUser($this->customerId);
        (new CartItemModel())->insert([
            'cart_id'    => $cart['id'],
            'product_id' => $this->productId,
            'quantity'   => 2,
        ]);

        $service = new OrderService();
        $created = $service->createOrderFromCart($this->customerId, $this->addressId, 'hemat');
        $this->assertSame(3, (int) (new ProductModel())->find($this->productId)['stock']);

        $cancelled = $service->cancelUnpaidByCustomer($created['order_id'], $this->customerId);
        $this->assertTrue($cancelled['ok']);
        $this->assertSame('cancelled', (new OrderModel())->find($created['order_id'])['order_status']);
        $this->assertSame(5, (int) (new ProductModel())->find($this->productId)['stock']);
    }
}
