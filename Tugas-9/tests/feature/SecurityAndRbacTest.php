<?php

namespace Tests\Feature;

use App\Models\AddressModel;
use App\Models\CartItemModel;
use App\Models\CartModel;
use App\Models\CategoryModel;
use App\Models\ProductModel;
use App\Models\UserModel;
use App\Services\OrderService;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

final class SecurityAndRbacTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $migrate     = true;
    protected $migrateOnce = false;
    protected $refresh     = true;
    protected $namespace   = 'App';

    private array $admin;
    private array $operator;
    private array $customerA;
    private array $customerB;
    private int $orderCustomerAId;

    protected function setUp(): void
    {
        parent::setUp();

        $userModel = new UserModel();
        $adminId   = (int) $userModel->insert([
            'name'          => 'Admin User',
            'email'         => 'admin@shopease.test',
            'password_hash' => password_hash('Admin123!', PASSWORD_DEFAULT),
            'role'          => 'admin',
            'is_active'     => 1,
        ], true);
        $this->admin = (array) $userModel->find($adminId);

        $opId = (int) $userModel->insert([
            'name'          => 'Operator User',
            'email'         => 'operator@shopease.test',
            'password_hash' => password_hash('Operator123!', PASSWORD_DEFAULT),
            'role'          => 'operator',
            'is_active'     => 1,
        ], true);
        $this->operator = (array) $userModel->find($opId);

        $custAId = (int) $userModel->insert([
            'name'          => 'Budi Customer',
            'email'         => 'budi@shopease.test',
            'password_hash' => password_hash('Customer123!', PASSWORD_DEFAULT),
            'role'          => 'customer',
            'is_active'     => 1,
        ], true);
        $this->customerA = (array) $userModel->find($custAId);

        $custBId = (int) $userModel->insert([
            'name'          => 'Siti Customer',
            'email'         => 'siti@shopease.test',
            'password_hash' => password_hash('Customer123!', PASSWORD_DEFAULT),
            'role'          => 'customer',
            'is_active'     => 1,
        ], true);
        $this->customerB = (array) $userModel->find($custBId);

        $catId = (int) (new CategoryModel())->insert([
            'name'      => 'Elektronik',
            'slug'      => 'elektronik',
            'is_active' => 1,
        ], true);

        $activeProdId = (int) (new ProductModel())->insert([
            'category_id' => $catId,
            'name'        => 'Headphone Aktif',
            'slug'        => 'headphone-aktif',
            'price'       => 500000.00,
            'stock'       => 10,
            'status'      => 'active',
        ], true);

        (new ProductModel())->insert([
            'category_id' => $catId,
            'name'        => 'Produk Rahasia Nonaktif',
            'slug'        => 'produk-rahasia-nonaktif',
            'price'       => 100000.00,
            'stock'       => 5,
            'status'      => 'inactive',
        ]);

        $addrA = (int) (new AddressModel())->insert([
            'user_id'        => $custAId,
            'recipient_name' => 'Budi',
            'phone'          => '08123456789',
            'address'        => 'Jl. Mawar No. 1',
            'city'           => 'Surabaya',
            'province'       => 'Jawa Timur',
            'postal_code'    => '60111',
            'is_default'     => 1,
        ], true);

        $cartA = (new CartModel())->getOrCreateForUser($custAId);
        (new CartItemModel())->insert([
            'cart_id'    => $cartA['id'],
            'product_id' => $activeProdId,
            'quantity'   => 1,
        ]);

        $created                = (new OrderService())->createOrderFromCart($custAId, $addrA, 'reguler');
        $this->orderCustomerAId = (int) $created['order_id'];
    }

    public function testInactiveProductDoesNotAppearInCatalogAndReturns404(): void
    {
        $catalog = $this->get('/products');
        $catalog->assertOK();
        $catalog->assertSee('Headphone Aktif');
        $catalog->assertDontSee('Produk Rahasia Nonaktif');

        $this->expectException(\CodeIgniter\Exceptions\PageNotFoundException::class);
        $this->get('/products/produk-rahasia-nonaktif');
    }

    public function testLoginFailureUsesGenericErrorMessage(): void
    {
        $resWrongEmail = $this->post('/login', [
            csrf_token() => csrf_hash(),
            'email'      => 'tidakada@shopease.test',
            'password'   => 'PasswordSalah123',
        ]);
        $resWrongEmail->assertRedirect();
        $err1 = session()->getFlashdata('error');

        $resWrongPass = $this->post('/login', [
            csrf_token() => csrf_hash(),
            'email'      => 'budi@shopease.test',
            'password'   => 'PasswordSalah123',
        ]);
        $resWrongPass->assertRedirect();
        $err2 = session()->getFlashdata('error');

        $this->assertNotEmpty($err1);
        $this->assertSame($err1, $err2);
    }

    public function testGuestCannotAccessPrivateCustomerOrAdminPages(): void
    {
        $this->get('/cart')->assertRedirectTo(base_url('/login'));
        $this->get('/checkout')->assertRedirectTo(base_url('/login'));
        $this->get('/orders')->assertRedirectTo(base_url('/login'));
        $this->get('/admin')->assertRedirectTo(base_url('/login'));
    }

    public function testCustomerIsForbiddenFromAdminEndpoints(): void
    {
        $session = $this->sessionFor($this->customerA);

        $this->withSession($session)->get('/admin')->assertStatus(403);
        $this->withSession($session)->get('/admin/products')->assertStatus(403);
        $this->withSession($session)->get('/admin/orders')->assertStatus(403);
        $this->withSession($session)->get('/admin/reports')->assertStatus(403);
    }

    public function testOperatorCanAccessOrdersButIsForbiddenFromAdminOnlyRoutes(): void
    {
        $session = $this->sessionFor($this->operator);

        $this->withSession($session)->get('/admin/orders')->assertOK();
        $this->withSession($session)->get('/admin/orders/' . $this->orderCustomerAId)->assertOK();

        $this->withSession($session)->get('/admin')->assertStatus(403);
        $this->withSession($session)->get('/admin/products')->assertStatus(403);
        $this->withSession($session)->get('/admin/categories')->assertStatus(403);
        $this->withSession($session)->get('/admin/users')->assertStatus(403);
        $this->withSession($session)->get('/admin/reports')->assertStatus(403);
    }

    public function testCustomerCannotViewAnotherCustomersOrder(): void
    {
        // Customer A dapat melihat pesanannya sendiri
        $this->withSession($this->sessionFor($this->customerA))
            ->get('/orders/' . $this->orderCustomerAId)
            ->assertOK();

        // Customer B harus ditolak (403 Forbidden) sesuai BR-006 / AC-10
        $this->withSession($this->sessionFor($this->customerB))
            ->get('/orders/' . $this->orderCustomerAId)
            ->assertStatus(403);
    }

    public function testAdminCanAccessDashboardProductsAndReports(): void
    {
        $session = $this->sessionFor($this->admin);

        $this->withSession($session)->get('/admin')->assertOK();
        $this->withSession($session)->get('/admin/categories')->assertOK();
        $this->withSession($session)->get('/admin/products')->assertOK();
        $this->withSession($session)->get('/admin/orders')->assertOK();
        $this->withSession($session)->get('/admin/users')->assertOK();
        $this->withSession($session)->get('/admin/reports')->assertOK();
    }

    public function testCustomerRegistrationStoresHashedPassword(): void
    {
        // Kirim dengan CSRF token yang valid
        $response = $this->post('/register', [
            csrf_token()       => csrf_hash(),
            'name'             => 'Andi Baru',
            'email'            => 'andi.baru@shopease.test',
            'phone'            => '081900001111',
            'password'         => 'Rahasia123!',
            'password_confirm' => 'Rahasia123!',
        ]);

        $response->assertRedirectTo(base_url('/'));

        $created = (new UserModel())->findByEmail('andi.baru@shopease.test');
        $this->assertNotNull($created);
        $this->assertSame('customer', $created['role']);
        $this->assertNotSame('Rahasia123!', $created['password_hash']);
        $this->assertTrue(password_verify('Rahasia123!', $created['password_hash']));
    }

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
