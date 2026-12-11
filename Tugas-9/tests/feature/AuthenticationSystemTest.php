<?php

namespace Tests\Feature;

use App\Models\UserModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

final class AuthenticationSystemTest extends CIUnitTestCase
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
    private array $inactiveUser;

    protected function setUp(): void
    {
        parent::setUp();

        $userModel     = new UserModel();
        $this->admin   = (array) $userModel->find((int) $userModel->insert([
            'name'          => 'Admin Auth',
            'email'         => 'admin.auth@shopease.test',
            'password_hash' => password_hash('Admin123!', PASSWORD_DEFAULT),
            'role'          => 'admin',
            'phone'         => '0811000001',
            'is_active'     => 1,
        ], true));

        $this->operator = (array) $userModel->find((int) $userModel->insert([
            'name'          => 'Operator Auth',
            'email'         => 'operator.auth@shopease.test',
            'password_hash' => password_hash('Operator123!', PASSWORD_DEFAULT),
            'role'          => 'operator',
            'phone'         => '0811000002',
            'is_active'     => 1,
        ], true));

        $this->customer = (array) $userModel->find((int) $userModel->insert([
            'name'          => 'Budi Auth',
            'email'         => 'budi.auth@shopease.test',
            'password_hash' => password_hash('Customer123!', PASSWORD_DEFAULT),
            'role'          => 'customer',
            'phone'         => '0812000003',
            'is_active'     => 1,
        ], true));

        $this->otherCustomer = (array) $userModel->find((int) $userModel->insert([
            'name'          => 'Siti Auth',
            'email'         => 'siti.auth@shopease.test',
            'password_hash' => password_hash('Customer123!', PASSWORD_DEFAULT),
            'role'          => 'customer',
            'phone'         => '0812000004',
            'is_active'     => 1,
        ], true));

        $this->inactiveUser = (array) $userModel->find((int) $userModel->insert([
            'name'          => 'Akun Nonaktif',
            'email'         => 'nonaktif.auth@shopease.test',
            'password_hash' => password_hash('Customer123!', PASSWORD_DEFAULT),
            'role'          => 'customer',
            'is_active'     => 0,
        ], true));
    }

    public function testGuestFilterRedirectsAuthenticatedUsersAwayFromLoginAndRegister(): void
    {
        $this->withSession($this->sessionFor($this->customer))
            ->get('/login')
            ->assertRedirectTo(base_url('/'));

        $this->withSession($this->sessionFor($this->admin))
            ->get('/register')
            ->assertRedirectTo(base_url('/admin'));

        $this->withSession($this->sessionFor($this->operator))
            ->get('/login')
            ->assertRedirectTo(base_url('/admin/orders'));
    }

    public function testLoginRedirectsEachRoleToCorrectDestination(): void
    {
        $resCustomer = $this->post('/login', [
            csrf_token() => csrf_hash(),
            'email'      => 'budi.auth@shopease.test',
            'password'   => 'Customer123!',
        ]);
        $resCustomer->assertRedirectTo(base_url('/'));
        $this->assertTrue((bool) session()->get('is_logged_in'));
        $this->assertSame('customer', session()->get('user_role'));

        // Logout lalu login sebagai operator
        $this->post('/logout', [csrf_token() => csrf_hash()])
            ->assertRedirectTo(base_url('/login'));
        $this->assertNull(session()->get('is_logged_in'));

        $resOp = $this->post('/login', [
            csrf_token() => csrf_hash(),
            'email'      => 'operator.auth@shopease.test',
            'password'   => 'Operator123!',
        ]);
        $resOp->assertRedirectTo(base_url('/admin/orders'));

        // Logout lalu login sebagai admin
        $this->post('/logout', [csrf_token() => csrf_hash()]);
        $resAdmin = $this->post('/login', [
            csrf_token() => csrf_hash(),
            'email'      => 'admin.auth@shopease.test',
            'password'   => 'Admin123!',
        ]);
        $resAdmin->assertRedirectTo(base_url('/admin'));
    }

    public function testInactiveUserCannotLogIn(): void
    {
        $res = $this->post('/login', [
            csrf_token() => csrf_hash(),
            'email'      => 'nonaktif.auth@shopease.test',
            'password'   => 'Customer123!',
        ]);

        $res->assertRedirect();
        $this->assertNull(session()->get('is_logged_in'));
        $this->assertStringContainsString('dinonaktifkan', (string) session()->getFlashdata('error'));
    }

    public function testUnauthenticatedGuestCannotAccessProfile(): void
    {
        $this->get('/profile')->assertRedirectTo(base_url('/login'));
    }

    public function testAllAuthenticatedRolesCanAccessProfilePage(): void
    {
        $resCustomer = $this->withSession($this->sessionFor($this->customer))->get('/profile');
        $resCustomer->assertOK();
        $resCustomer->assertSee('Informasi Profil');
        $resCustomer->assertSee('Ganti Password');

        $resOperator = $this->withSession($this->sessionFor($this->operator))->get('/profile');
        $resOperator->assertOK();
        $resOperator->assertSee('Operator Auth');

        $resAdmin = $this->withSession($this->sessionFor($this->admin))->get('/profile');
        $resAdmin->assertOK();
        $resAdmin->assertSee('Admin Auth');
    }

    public function testUpdateProfilePersistsChangesAndSyncsSession(): void
    {
        $res = $this->withSession($this->sessionFor($this->customer))
            ->post('/profile/update', [
                csrf_token() => csrf_hash(),
                'name'       => 'Budi Santoso Updated',
                'email'      => 'budi.updated@shopease.test',
                'phone'      => '08199998888',
            ]);

        $res->assertRedirectTo(base_url('/profile'));

        $updated = (new UserModel())->find($this->customer['id']);
        $this->assertSame('Budi Santoso Updated', $updated['name']);
        $this->assertSame('budi.updated@shopease.test', $updated['email']);
        $this->assertSame('08199998888', $updated['phone']);
        $this->assertSame('Budi Santoso Updated', session()->get('user_name'));
        $this->assertSame('budi.updated@shopease.test', session()->get('user_email'));
    }

    public function testUpdateProfileRejectsDuplicateEmailBelongingToAnotherUser(): void
    {
        $res = $this->withSession($this->sessionFor($this->customer))
            ->post('/profile/update', [
                csrf_token() => csrf_hash(),
                'name'       => 'Budi Auth',
                'email'      => 'siti.auth@shopease.test', // milik user lain
                'phone'      => '0812000003',
            ]);

        $res->assertRedirectTo(base_url('/profile'));
        $unchanged = (new UserModel())->find($this->customer['id']);
        $this->assertSame('budi.auth@shopease.test', $unchanged['email']);
    }

    public function testChangePasswordSucceedsAndUpdatesHash(): void
    {
        $res = $this->withSession($this->sessionFor($this->customer))
            ->post('/profile/password', [
                csrf_token()           => csrf_hash(),
                'current_password'     => 'Customer123!',
                'new_password'         => 'PasswordBaru99!',
                'new_password_confirm' => 'PasswordBaru99!',
            ]);

        $res->assertRedirectTo(base_url('/profile'));
        $this->assertStringContainsString('berhasil diubah', (string) session()->getFlashdata('success'));

        $updated = (new UserModel())->find($this->customer['id']);
        $this->assertTrue(password_verify('PasswordBaru99!', (string) $updated['password_hash']));
        $this->assertFalse(password_verify('Customer123!', (string) $updated['password_hash']));
    }

    public function testChangePasswordRejectsWrongCurrentPasswordAndSamePassword(): void
    {
        // 1. Password lama salah
        $resWrong = $this->withSession($this->sessionFor($this->customer))
            ->post('/profile/password', [
                csrf_token()           => csrf_hash(),
                'current_password'     => 'SalahBanget123!',
                'new_password'         => 'PasswordBaru99!',
                'new_password_confirm' => 'PasswordBaru99!',
            ]);
        $resWrong->assertRedirectTo(base_url('/profile'));
        $this->assertStringContainsString('tidak sesuai', (string) session()->getFlashdata('error'));

        // 2. Password baru sama persis dengan password lama
        $resSame = $this->withSession($this->sessionFor($this->customer))
            ->post('/profile/password', [
                csrf_token()           => csrf_hash(),
                'current_password'     => 'Customer123!',
                'new_password'         => 'Customer123!',
                'new_password_confirm' => 'Customer123!',
            ]);
        $resSame->assertRedirectTo(base_url('/profile'));
        $this->assertStringContainsString('tidak boleh sama', (string) session()->getFlashdata('error'));
    }

    public function testLoginThrottlingBlocksExcessiveFailedAttempts(): void
    {
        $targetEmail = 'throttle.target@shopease.test';

        for ($i = 1; $i <= 5; $i++) {
            $this->post('/login', [
                csrf_token() => csrf_hash(),
                'email'      => $targetEmail,
                'password'   => 'WrongPass123!',
            ]);
        }

        // Percobaan ke-6 dalam 1 menit harus diblokir Throttler
        $blocked = $this->post('/login', [
            csrf_token() => csrf_hash(),
            'email'      => $targetEmail,
            'password'   => 'WrongPass123!',
        ]);
        $blocked->assertRedirect();
        $this->assertStringContainsString('Terlalu banyak percobaan login', (string) session()->getFlashdata('error'));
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
