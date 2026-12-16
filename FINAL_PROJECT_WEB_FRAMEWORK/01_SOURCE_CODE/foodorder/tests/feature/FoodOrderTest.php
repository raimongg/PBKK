<?php

namespace Tests\Feature;

use App\Database\Seeds\FoodOrderSeeder;
use App\Models\CartModel;
use App\Models\CategoryModel;
use App\Models\MenuModel;
use App\Models\OrderModel;
use App\Models\ReservationModel;
use App\Models\UserModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

final class FoodOrderTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $migrate     = true;
    protected $migrateOnce = false;
    protected $refresh     = true;
    protected $namespace   = 'App';
    protected $seed        = FoodOrderSeeder::class;

    private function adminSession(): array
    {
        return [
            'isLoggedIn' => true,
            'user_id'    => 1,
            'user_nama'  => 'Administrator FoodOrder',
            'user_email' => 'admin@foodorder.id',
            'user_role'  => 'admin',
        ];
    }

    private function kasirSession(): array
    {
        return [
            'isLoggedIn' => true,
            'user_id'    => 2,
            'user_nama'  => 'Rina Kasir',
            'user_email' => 'kasir@foodorder.id',
            'user_role'  => 'kasir',
        ];
    }

    private function customerSession(): array
    {
        return [
            'isLoggedIn' => true,
            'user_id'    => 3,
            'user_nama'  => 'Budi Santoso',
            'user_email' => 'budi@foodorder.id',
            'user_role'  => 'customer',
        ];
    }

    private function postWithCsrf(string $uri, array $params = [], ?array $session = null)
    {
        $security              = service('security');
        $tokenName             = $security->getTokenName();
        $hash                  = $security->getHash();
        $cookieName            = config('Security')->cookieName;
        $_COOKIE[$cookieName]  = $hash;
        $params[$tokenName]    = $hash;

        if ($session !== null) {
            return $this->withSession($session)->post($uri, $params);
        }

        return $this->post($uri, $params);
    }

    public function testHomeCatalogLoadsAndFilters(): void
    {
        $result = $this->get('/');
        $result->assertOK();
        $result->assertSee('Nasi Goreng Spesial');
        $result->assertSee('Es Kopi Susu Gula Aren');

        $filtered = $this->get('/?category=2');
        $filtered->assertOK();
        $filtered->assertSee('Es Kopi Susu Gula Aren');
        $filtered->assertDontSee('Nasi Goreng Spesial');

        $detail = $this->get('/menu/nasi-goreng-spesial');
        $detail->assertOK();
        $detail->assertSee('Nasi Goreng Spesial');
    }

    public function testAuthenticationLoginAndRegister(): void
    {
        $loginPage = $this->get('/login');
        $loginPage->assertOK();

        // Login gagal
        $badLogin = $this->postWithCsrf('/login', [
            'email'    => 'admin@foodorder.id',
            'password' => 'salah123',
        ]);
        $badLogin->assertRedirect();

        // Login sukses Admin
        $goodLogin = $this->postWithCsrf('/login', [
            'email'    => 'admin@foodorder.id',
            'password' => 'admin123',
        ]);
        $goodLogin->assertRedirectTo('/admin/dashboard');

        // Registrasi Customer baru
        $reg = $this->postWithCsrf('/register', [
            'nama'             => 'Andi Wijaya',
            'email'            => 'andi@foodorder.id',
            'no_hp'            => '081355566677',
            'alamat'           => 'Jl. Diponegoro No. 10',
            'password'         => 'rahasia123',
            'password_confirm' => 'rahasia123',
        ]);
        $reg->assertRedirectTo('/');

        $userModel = new UserModel();
        $created   = $userModel->findByEmail('andi@foodorder.id');
        $this->assertNotNull($created);
        $this->assertSame('customer', $created['role']);
    }

    public function testRoleBasedAuthorizationGuards(): void
    {
        // Guest tidak boleh akses /admin/dashboard atau /cart
        $this->get('/admin/dashboard')->assertRedirectTo('/login');
        $this->get('/cart')->assertRedirectTo('/login');

        // Customer tidak boleh akses /admin/dashboard
        $this->withSession($this->customerSession())
            ->get('/admin/dashboard')
            ->assertRedirectTo('/');

        // Kasir boleh akses dashboard, orders, reports, tapi TIDAK boleh akses CRUD master
        $this->withSession($this->kasirSession())
            ->get('/admin/dashboard')
            ->assertOK();
        $this->withSession($this->kasirSession())
            ->get('/admin/orders')
            ->assertOK();
        $this->withSession($this->kasirSession())
            ->get('/admin/reports')
            ->assertOK();
        $this->withSession($this->kasirSession())
            ->get('/admin/categories')
            ->assertRedirectTo('/admin/dashboard');
        $this->withSession($this->kasirSession())
            ->get('/admin/menus')
            ->assertRedirectTo('/admin/dashboard');
        $this->withSession($this->kasirSession())
            ->get('/admin/users')
            ->assertRedirectTo('/admin/dashboard');
    }

    public function testAdminCrudCategoriesMenusAndUsers(): void
    {
        // 1. CRUD Category
        $this->postWithCsrf('/admin/categories/store', [
            'nama_kategori' => 'Minuman Hangat',
            'deskripsi'     => 'Kopi dan teh hangat',
            'ikon'          => 'bi-cup-hot',
        ], $this->adminSession())->assertRedirectTo('/admin/categories');

        $catModel = new CategoryModel();
        $newCat   = $catModel->where('nama_kategori', 'Minuman Hangat')->first();
        $this->assertNotNull($newCat);

        $this->postWithCsrf('/admin/categories/update/' . $newCat['id'], [
            'nama_kategori' => 'Minuman Hangat Spesial',
            'deskripsi'     => 'Racikan hangat pilihan',
            'ikon'          => 'bi-cup-hot',
        ], $this->adminSession())->assertRedirectTo('/admin/categories');

        $this->assertSame('Minuman Hangat Spesial', $catModel->find($newCat['id'])['nama_kategori']);

        // 2. CRUD Menu
        $this->postWithCsrf('/admin/menus/store', [
            'category_id' => $newCat['id'],
            'nama_menu'   => 'Wedang Jahe Madu',
            'harga'       => 15000,
            'stok'        => 20,
            'deskripsi'   => 'Jahe merah hangat dengan madu murni.',
            'is_tersedia' => 1,
        ], $this->adminSession())->assertRedirectTo('/admin/menus');

        $menuModel = new MenuModel();
        $newMenu   = $menuModel->where('nama_menu', 'Wedang Jahe Madu')->first();
        $this->assertNotNull($newMenu);

        // Hapus menu & kategori baru
        $this->postWithCsrf('/admin/menus/delete/' . $newMenu['id'], [], $this->adminSession())
            ->assertRedirectTo('/admin/menus');
        $this->assertNull($menuModel->find($newMenu['id']));

        $this->postWithCsrf('/admin/categories/delete/' . $newCat['id'], [], $this->adminSession())
            ->assertRedirectTo('/admin/categories');
        $this->assertNull($catModel->find($newCat['id']));

        // 3. CRUD User
        $this->postWithCsrf('/admin/users/store', [
            'nama'      => 'Dina Kasir Baru',
            'email'     => 'dina@foodorder.id',
            'role'      => 'kasir',
            'password'  => 'kasir123',
            'no_hp'     => '081277788899',
            'is_active' => 1,
        ], $this->adminSession())->assertRedirectTo('/admin/users');

        $userModel = new UserModel();
        $newUser   = $userModel->findByEmail('dina@foodorder.id');
        $this->assertNotNull($newUser);
        $this->assertSame('kasir', $newUser['role']);

        $this->postWithCsrf('/admin/users/delete/' . $newUser['id'], [], $this->adminSession())
            ->assertRedirectTo('/admin/users');
        $this->assertNull($userModel->find($newUser['id']));
    }

    public function testCustomerCartCheckoutCancelAndKasirOrderFlow(): void
    {
        $menuModel = new MenuModel();
        $stokAwal  = (int) $menuModel->find(1)['stok']; // Nasi Goreng Spesial

        // Customer menambah menu ke keranjang
        $this->postWithCsrf('/cart/add', [
            'menu_id' => 1,
            'qty'     => 2,
            'catatan' => 'Pedas sedang',
        ], $this->customerSession())->assertRedirect();

        $cartModel = new CartModel();
        $cartItem  = $cartModel->where('user_id', 3)->where('menu_id', 1)->first();
        $this->assertNotNull($cartItem);
        $this->assertSame(2, (int) $cartItem['qty']);

        // Customer checkout
        $this->postWithCsrf('/checkout', [
            'tipe_pesanan'      => 'dine_in',
            'nomor_meja'        => 'Meja 12',
            'metode_pembayaran' => 'qris',
            'catatan'           => 'Antar cepat ya',
        ], $this->customerSession())->assertRedirect();

        // Stok berkurang 2 & keranjang kosong
        $this->assertSame($stokAwal - 2, (int) $menuModel->find(1)['stok']);
        $this->assertSame(0, $cartModel->where('user_id', 3)->countAllResults());

        $orderModel = new OrderModel();
        $latest     = $orderModel->orderBy('id', 'DESC')->first();
        $this->assertNotNull($latest);
        $this->assertSame('menunggu', $latest['status_pesanan']);
        $this->assertEquals(56000, (float) $latest['total_harga']);

        // Customer melihat detail pesanan
        $detailRes = $this->withSession($this->customerSession())
            ->get('/orders/' . $latest['id']);
        $detailRes->assertOK();
        $detailRes->assertSee($latest['kode_pesanan']);

        // Kasir memproses pesanan menjadi selesai & lunas
        $this->postWithCsrf('/admin/orders/' . $latest['id'] . '/status', [
            'status_pesanan'    => 'selesai',
            'status_pembayaran' => 'lunas',
        ], $this->kasirSession())->assertRedirectTo('/admin/orders/' . $latest['id']);

        $updated = $orderModel->find($latest['id']);
        $this->assertSame('selesai', $updated['status_pesanan']);
        $this->assertSame('lunas', $updated['status_pembayaran']);
        $this->assertSame(2, (int) $updated['handled_by']);

        // Struk & Laporan & Export CSV berjalan normal
        $receiptRes = $this->withSession($this->kasirSession())
            ->get('/admin/orders/' . $latest['id'] . '/receipt');
        $receiptRes->assertOK();
        $receiptRes->assertSee($latest['kode_pesanan']);

        $csvRes = $this->withSession($this->kasirSession())
            ->get('/admin/reports/export?start_date=2026-12-01&end_date=2026-12-31');
        $csvRes->assertOK();
        $this->assertStringContainsString($latest['kode_pesanan'], $csvRes->getBody());
    }

    public function testOrderCancellationRestoresMenuStock(): void
    {
        $menuModel = new MenuModel();
        $stokAwal  = (int) $menuModel->find(2)['stok']; // Ayam Bakar Madu

        $this->postWithCsrf('/cart/add', [
            'menu_id' => 2,
            'qty'     => 3,
        ], $this->customerSession())->assertRedirect();

        $this->postWithCsrf('/checkout', [
            'tipe_pesanan'      => 'take_away',
            'metode_pembayaran' => 'tunai',
        ], $this->customerSession())->assertRedirect();

        $this->assertSame($stokAwal - 3, (int) $menuModel->find(2)['stok']);

        $orderModel = new OrderModel();
        $latest     = $orderModel->orderBy('id', 'DESC')->first();

        // Customer membatalkan pesanan yang masih 'menunggu'
        $this->postWithCsrf('/orders/' . $latest['id'] . '/cancel', [], $this->customerSession())
            ->assertRedirectTo('/orders/' . $latest['id']);

        $this->assertSame('dibatalkan', $orderModel->find($latest['id'])['status_pesanan']);
        $this->assertSame($stokAwal, (int) $menuModel->find(2)['stok']);
    }

    public function testLiveSearchPriceFilterStepperFavoritesVoucherReorderAndReviews(): void
    {
        // 1. Live Search API + Filter Rentang Harga (< 20rb)
        $apiRes = $this->withHeaders(['X-Requested-With' => 'XMLHttpRequest', 'Accept' => 'application/json'])
            ->get('/api/menus?price_range=under20');
        $apiRes->assertOK();
        $json = json_decode((string) $apiRes->getJSON(), true);
        $this->assertTrue($json['ok']);
        $this->assertGreaterThan(0, $json['count']);
        foreach ($json['menus'] as $m) {
            $this->assertLessThanOrEqual(20000, (float) $m['harga']);
        }

        // 2. AJAX Add with Variant + Add-on & Inline Stepper set-qty
        $addRes = $this->withHeaders(['X-Requested-With' => 'XMLHttpRequest', 'Accept' => 'application/json'])
            ->postWithCsrf('/cart/add', [
                'menu_id' => 1,
                'qty'     => 1,
                'varian'  => 'Ekstra Pedas',
                'addons'  => ['Extra Telur Mata Sapi'],
                'catatan' => 'Tanpa bawang',
            ], $this->customerSession());
        $addRes->assertOK();
        $addJson = json_decode((string) $addRes->getJSON(), true);
        $this->assertTrue($addJson['ok']);
        $this->assertSame(1, $addJson['itemQty']);
        // 28.000 + 2.000 (Ekstra Pedas) + 5.000 (Extra Telur) = 35.000
        $this->assertEquals(35000, (float) $addJson['cartTotal']);

        $stepRes = $this->withHeaders(['X-Requested-With' => 'XMLHttpRequest', 'Accept' => 'application/json'])
            ->postWithCsrf('/cart/set-qty', [
                'menu_id' => 1,
                'qty'     => 2,
            ], $this->customerSession());
        $stepRes->assertOK();
        $stepJson = json_decode((string) $stepRes->getJSON(), true);
        $this->assertSame(2, $stepJson['itemQty']);
        $this->assertEquals(70000, (float) $stepJson['cartTotal']);

        // 3. Cek Voucher HEMAT15 (15% dari 70.000 = 10.500) + Delivery Ongkir 10.000
        $vRes = $this->withHeaders(['X-Requested-With' => 'XMLHttpRequest', 'Accept' => 'application/json'])
            ->postWithCsrf('/voucher/check', [
                'voucher_code' => 'HEMAT15',
                'tipe_pesanan' => 'delivery',
            ], $this->customerSession());
        $vRes->assertOK();
        $vJson = json_decode((string) $vRes->getJSON(), true);
        $this->assertTrue($vJson['ok']);
        $this->assertEquals(10000, (float) $vJson['ongkir']);
        $this->assertEquals(10500, (float) $vJson['discount']);
        $this->assertEquals(69500, (float) $vJson['grandTotal']);

        // 4. Favorit Toggle
        $favRes = $this->withHeaders(['X-Requested-With' => 'XMLHttpRequest', 'Accept' => 'application/json'])
            ->postWithCsrf('/favorites/toggle', ['menu_id' => 2], $this->customerSession());
        $favRes->assertOK();
        $favJson = json_decode((string) $favRes->getJSON(), true);
        $this->assertTrue($favJson['ok']);
        $this->assertTrue($favJson['isFavorite']);

        // 5. Pesan Lagi (1-klik Reorder dari pesanan #1)
        $this->postWithCsrf('/orders/1/reorder', [], $this->customerSession())
            ->assertRedirectTo('/cart');

        // 6. Kirim Rating & Ulasan untuk menu pada pesanan selesai (#1)
        $this->postWithCsrf('/reviews/store', [
            'menu_id'  => 1,
            'order_id' => 1,
            'rating'   => 5,
            'komentar' => 'Sangat lezat, porsi melimpah dan cepat disajikan.',
        ], $this->customerSession())->assertRedirect();
    }

    public function testTableBookingAndWesternMenuCatalog(): void
    {
        // 1. Kategori Makanan Western memuat 4 menu baru
        $west = $this->get('/?category=6');
        $west->assertOK();
        $west->assertSee('Beef Sirloin Steak');
        $west->assertSee('Spaghetti Carbonara Creamy');
        $west->assertSee('Classic Smash Cheese Burger');
        $west->assertSee('Crispy Chicken Parmigiana');

        // 2. Halaman Booking Tempat terbuka normal
        $bookingPage = $this->get('/booking');
        $bookingPage->assertOK();
        $bookingPage->assertSee('Booking Tempat');

        // 3. Customer membuat reservasi meja baru dengan DP yang disepakati
        $tomorrow = date('Y-m-d', strtotime('+2 days'));
        $this->postWithCsrf('/booking', [
            'nama_pemesan'    => 'Budi Santoso',
            'no_hp'           => '081234567890',
            'email'           => 'budi@foodorder.id',
            'tanggal_booking' => $tomorrow,
            'jam_booking'     => '19:00',
            'jumlah_tamu'     => 6,
            'area_tempat'     => 'vip_room',
            'dp_nominal'      => 200000,
            'metode_dp'       => 'transfer',
            'catatan'         => 'Makan malam tim kampus',
        ], $this->customerSession())->assertRedirectTo('/booking');

        $resModel = new ReservationModel();
        $created  = $resModel->orderBy('id', 'DESC')->first();
        $this->assertNotNull($created);
        $this->assertSame('vip_room', $created['area_tempat']);
        $this->assertEquals(200000, (float) $created['dp_nominal']);
        $this->assertSame('transfer', $created['metode_dp']);
        $this->assertSame('belum_bayar', $created['status_dp']);
        $this->assertSame('menunggu', $created['status_booking']);

        // 4. Kasir memverifikasi DP lunas, mengonfirmasi booking & menetapkan nomor meja
        $this->postWithCsrf('/admin/reservations/' . $created['id'] . '/status', [
            'status_booking' => 'dikonfirmasi',
            'status_dp'      => 'lunas',
            'nomor_meja'     => 'VIP 01',
        ], $this->kasirSession())->assertRedirectTo('/admin/reservations');

        $confirmed = $resModel->find($created['id']);
        $this->assertSame('dikonfirmasi', $confirmed['status_booking']);
        $this->assertSame('lunas', $confirmed['status_dp']);
        $this->assertSame('VIP 01', $confirmed['nomor_meja']);
        $this->assertSame(2, (int) $confirmed['handled_by']);
    }

    public function testCheckoutRedirectsToMethodSpecificPaymentPage(): void
    {
        $orderModel = new OrderModel();

        // 1. Checkout dengan metode QRIS -> redirect ke /orders/{id}/payment menampilkan QRIS ManganRek
        $this->postWithCsrf('/cart/add', ['menu_id' => 1, 'qty' => 1], $this->customerSession())->assertRedirect();
        $resQris = $this->postWithCsrf('/checkout', [
            'tipe_pesanan'      => 'dine_in',
            'nomor_meja'        => 'Meja 03',
            'metode_pembayaran' => 'qris',
        ], $this->customerSession());

        $qrisOrder = $orderModel->orderBy('id', 'DESC')->first();
        $resQris->assertRedirectTo('/orders/' . $qrisOrder['id'] . '/payment');

        $payPageQris = $this->withSession($this->customerSession())->get('/orders/' . $qrisOrder['id'] . '/payment');
        $payPageQris->assertOK();
        $payPageQris->assertSee('QRIS ManganRek');

        // Konfirmasi pembayaran QRIS -> status menjadi lunas
        $this->postWithCsrf('/orders/' . $qrisOrder['id'] . '/confirm-payment', [], $this->customerSession())
            ->assertRedirectTo('/orders/' . $qrisOrder['id']);
        $this->assertSame('lunas', $orderModel->find($qrisOrder['id'])['status_pembayaran']);

        // 2. Checkout dengan metode Transfer Bank -> menampilkan rekening BCA & Mandiri
        $this->postWithCsrf('/cart/add', ['menu_id' => 3, 'qty' => 1], $this->customerSession())->assertRedirect();
        $this->postWithCsrf('/checkout', [
            'tipe_pesanan'      => 'take_away',
            'metode_pembayaran' => 'transfer',
        ], $this->customerSession())->assertRedirect();

        $tfOrder = $orderModel->orderBy('id', 'DESC')->first();
        $payPageTf = $this->withSession($this->customerSession())->get('/orders/' . $tfOrder['id'] . '/payment');
        $payPageTf->assertOK();
        $payPageTf->assertSee('Bank BCA');
        $payPageTf->assertSee('Bank Mandiri');
    }
}
