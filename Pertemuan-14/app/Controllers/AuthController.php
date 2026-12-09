<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    public function login()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to($this->homeRouteForRole((string) session()->get('user_role')));
        }

        return view('auth/login', [
            'title' => 'Masuk ke TIKETIN',
        ]);
    }

    public function attemptLogin()
    {
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required|min_length[4]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $email    = strtolower(trim((string) $this->request->getPost('email')));
        $password = (string) $this->request->getPost('password');

        $userModel = new UserModel();
        $user      = $userModel->findByEmail($email);

        if (! $user || ! password_verify($password, $user['password_hash'])) {
            return redirect()->back()->withInput()->with('error', 'Email atau kata sandi tidak sesuai.');
        }

        if ((int) $user['is_active'] !== 1) {
            return redirect()->back()->withInput()->with('error', 'Akun Anda sedang dinonaktifkan. Hubungi Admin TIKETIN.');
        }

        session()->set([
            'isLoggedIn'       => true,
            'user_id'          => (int) $user['id'],
            'user_name'        => $user['name'],
            'user_email'       => $user['email'],
            'user_phone'       => $user['phone'],
            'user_role'        => $user['role'],
            'organizer_name'   => $user['organizer_name'] ?? '',
            'organizer_status' => $user['organizer_status'] ?? 'none',
        ]);

        $redirectUrl = session()->get('redirect_url');
        session()->remove('redirect_url');

        if ($user['role'] !== 'customer') {
            return redirect()->to($this->homeRouteForRole($user['role']))
                ->with('success', 'Selamat datang, ' . $user['name'] . '!');
        }

        return redirect()->to($redirectUrl ?: '/')->with('success', 'Berhasil masuk! Selamat mencari & memesan tiket konser.');
    }

    public function register()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/');
        }

        return view('auth/register', [
            'title' => 'Daftar Akun TIKETIN',
        ]);
    }

    public function attemptRegister()
    {
        $accountType = (string) ($this->request->getPost('account_type') ?: 'customer');
        $isOrganizer = ($accountType === 'organizer');

        $rules = [
            'name'             => 'required|min_length[3]|max_length[120]',
            'email'            => 'required|valid_email|is_unique[users.email]',
            'phone'            => 'required|min_length[8]|max_length[25]',
            'password'         => 'required|min_length[6]',
            'password_confirm' => 'required|matches[password]',
        ];

        if ($isOrganizer) {
            $rules['organizer_name'] = 'required|min_length[3]|max_length[150]';
        }

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $name          = trim((string) $this->request->getPost('name'));
        $email         = strtolower(trim((string) $this->request->getPost('email')));
        $phone         = trim((string) $this->request->getPost('phone'));
        $organizerName = $isOrganizer ? trim((string) $this->request->getPost('organizer_name')) : null;
        $role          = $isOrganizer ? 'organizer' : 'customer';
        $orgStatus     = $isOrganizer ? 'pending' : 'none';

        $userModel = new UserModel();
        $userId    = $userModel->insert([
            'name'             => $name,
            'email'            => $email,
            'phone'            => $phone,
            'password_hash'    => password_hash((string) $this->request->getPost('password'), PASSWORD_BCRYPT),
            'role'             => $role,
            'organizer_name'   => $organizerName,
            'organizer_status' => $orgStatus,
            'is_active'        => 1,
        ]);

        session()->set([
            'isLoggedIn'       => true,
            'user_id'          => (int) $userId,
            'user_name'        => $name,
            'user_email'       => $email,
            'user_phone'       => $phone,
            'user_role'        => $role,
            'organizer_name'   => $organizerName ?? '',
            'organizer_status' => $orgStatus,
        ]);

        if ($isOrganizer) {
            return redirect()->to('/organizer')
                ->with('success', 'Akun Organizer berhasil didaftarkan! Status Anda sedang menunggu verifikasi oleh Admin TIKETIN.');
        }

        return redirect()->to('/')->with('success', 'Akun Customer berhasil dibuat! Anda dapat langsung memesan tiket konser.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/')->with('success', 'Anda telah keluar dari TIKETIN.');
    }

    private function homeRouteForRole(string $role): string
    {
        return match ($role) {
            'admin'     => '/admin',
            'organizer' => '/organizer',
            'officer'   => '/officer',
            default     => '/',
        };
    }
}
