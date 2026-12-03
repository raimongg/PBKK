<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    public function login()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to(session()->get('user_role') === 'admin' ? '/admin/dashboard' : '/customer/dashboard');
        }

        return view('auth/login', [
            'title' => 'Masuk - Kopi Nusantara',
        ]);
    }

    public function attemptLogin()
    {
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required|min_length[6]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $email    = trim((string) $this->request->getPost('email'));
        $password = (string) $this->request->getPost('password');

        $userModel = new UserModel();
        $user      = $userModel->where('email', $email)->first();

        if (! $user || ! password_verify($password, $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Email atau kata sandi salah.');
        }

        session()->set([
            'isLoggedIn' => true,
            'user_id'    => (int) $user['id'],
            'user_name'  => $user['name'],
            'user_email' => $user['email'],
            'user_role'  => $user['role'],
        ]);

        if ($user['role'] === 'admin') {
            return redirect()->to('/admin/dashboard')->with('success', 'Selamat datang kembali, ' . $user['name'] . '!');
        }

        $cart = session()->get('cart') ?? [];
        if (! empty($cart)) {
            return redirect()->to('/keranjang')->with('success', 'Login berhasil! Silakan lanjutkan checkout pesanan Anda.');
        }

        return redirect()->to('/customer/dashboard')->with('success', 'Selamat datang, ' . $user['name'] . '!');
    }

    public function register()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to(session()->get('user_role') === 'admin' ? '/admin/dashboard' : '/customer/dashboard');
        }

        return view('auth/register', [
            'title' => 'Daftar Pelanggan - Kopi Nusantara',
        ]);
    }

    public function attemptRegister()
    {
        $rules = [
            'name'             => 'required|min_length[3]|max_length[100]',
            'email'            => 'required|valid_email|max_length[120]|is_unique[users.email]',
            'phone'            => 'permit_empty|max_length[25]',
            'address'          => 'permit_empty|max_length[500]',
            'password'         => 'required|min_length[6]',
            'password_confirm' => 'required|matches[password]',
        ];

        $messages = [
            'email' => [
                'is_unique' => 'Email tersebut sudah terdaftar. Silakan gunakan email lain.',
            ],
            'password_confirm' => [
                'matches' => 'Konfirmasi kata sandi tidak cocok.',
            ],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();
        $userId    = $userModel->insert([
            'name'     => trim((string) $this->request->getPost('name')),
            'email'    => trim((string) $this->request->getPost('email')),
            'password' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'     => 'customer',
            'phone'    => trim((string) $this->request->getPost('phone')) ?: null,
            'address'  => trim((string) $this->request->getPost('address')) ?: null,
        ]);

        session()->set([
            'isLoggedIn' => true,
            'user_id'    => (int) $userId,
            'user_name'  => trim((string) $this->request->getPost('name')),
            'user_email' => trim((string) $this->request->getPost('email')),
            'user_role'  => 'customer',
        ]);

        return redirect()->to('/customer/dashboard')->with('success', 'Pendaftaran berhasil! Selamat menikmati sajian Kopi Nusantara.');
    }

    public function logout()
    {
        session()->remove(['isLoggedIn', 'user_id', 'user_name', 'user_email', 'user_role']);

        return redirect()->to('/login')->with('success', 'Anda telah keluar dari akun.');
    }
}
