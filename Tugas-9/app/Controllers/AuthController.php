<?php

namespace App\Controllers;

use App\Services\AuthService;
use Config\Services;

class AuthController extends BaseController
{
    public function loginForm()
    {
        return view('auth/login', [
            'title' => 'Masuk ke ShopEase',
        ]);
    }

    public function login()
    {
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required|min_length[6]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $email    = strtolower(trim((string) $this->request->getPost('email')));
        $password = (string) $this->request->getPost('password');

        // Rate limiting login (maksimal 5 percobaan gagal per menit per IP + email)
        $throttler   = Services::throttler();
        $throttleKey = 'login_' . md5($this->request->getIPAddress() . '|' . $email);
        if ($throttler->check($throttleKey, 5, MINUTE) === false) {
            return redirect()->back()->withInput()->with(
                'error',
                'Terlalu banyak percobaan login. Silakan tunggu sekitar 1 menit lalu coba kembali.'
            );
        }

        $auth   = new AuthService();
        $result = $auth->attemptLogin($email, $password);

        if (! $result['ok']) {
            return redirect()->back()->withInput()->with('error', $result['error']);
        }

        $user     = $result['user'];
        $session  = session();
        $intended = (string) $session->get('intended_url');
        $session->remove('intended_url');

        if ($intended !== '' && str_starts_with($intended, base_url())) {
            return redirect()->to($intended)->with('success', 'Selamat datang kembali, ' . $user['name'] . '!');
        }

        return redirect()->to($auth->defaultRedirectPathForRole((string) $user['role']))
            ->with('success', 'Selamat datang kembali, ' . $user['name'] . '!');
    }

    public function registerForm()
    {
        return view('auth/register', [
            'title' => 'Daftar Akun Customer',
        ]);
    }

    public function register()
    {
        $rules = [
            'name'             => 'required|min_length[3]|max_length[120]',
            'email'            => 'required|valid_email|max_length[150]|is_unique[users.email]',
            'phone'            => 'permit_empty|max_length[30]',
            'password'         => 'required|min_length[8]|max_length[72]',
            'password_confirm' => 'required|matches[password]',
        ];

        $messages = [
            'email' => [
                'is_unique' => 'Email tersebut sudah terdaftar. Silakan gunakan email lain atau login.',
            ],
            'password' => [
                'min_length' => 'Password minimal 8 karakter.',
            ],
            'password_confirm' => [
                'matches' => 'Konfirmasi password tidak cocok.',
            ],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $result = (new AuthService())->registerCustomer(
            (string) $this->request->getPost('name'),
            (string) $this->request->getPost('email'),
            (string) $this->request->getPost('password'),
            (string) $this->request->getPost('phone')
        );

        if (! $result['ok']) {
            return redirect()->back()->withInput()->with('error', $result['error']);
        }

        return redirect()->to('/')->with('success', 'Registrasi berhasil! Selamat berbelanja di ShopEase.');
    }

    public function logout()
    {
        (new AuthService())->destroySession();

        return redirect()->to('/login')->with('success', 'Anda telah keluar dengan aman.');
    }
}
