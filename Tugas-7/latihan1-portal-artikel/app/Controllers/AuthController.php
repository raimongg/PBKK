<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;

class AuthController extends BaseController
{
    public function login(): string|RedirectResponse
    {
        if (session()->get('isLoggedIn')) {
            return $this->redirectToDashboard();
        }

        return view('auth/login', [
            'title' => 'Login - Portal Artikel Kampus',
        ]);
    }

    public function attemptLogin(): RedirectResponse
    {
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required|min_length[4]',
        ];

        $messages = [
            'email' => [
                'required'    => 'Email wajib diisi.',
                'valid_email' => 'Format email tidak valid.',
            ],
            'password' => [
                'required'   => 'Password wajib diisi.',
                'min_length' => 'Password minimal 4 karakter.',
            ],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $email    = strtolower(trim((string) $this->request->getPost('email')));
        $password = (string) $this->request->getPost('password');

        $userModel = new UserModel();
        $user      = $userModel->where('email', $email)->first();

        if (! $user || ! password_verify($password, $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Email atau password yang Anda masukkan salah.');
        }

        session()->regenerate(true);
        session()->set([
            'isLoggedIn' => true,
            'user_id'    => (int) $user['id'],
            'name'       => $user['name'],
            'email'      => $user['email'],
            'role'       => $user['role'],
            'avatar'     => $user['avatar'],
        ]);

        return $this->redirectToDashboard()
            ->with('success', 'Selamat datang kembali, ' . $user['name'] . '!');
    }

    public function register(): string|RedirectResponse
    {
        if (session()->get('isLoggedIn')) {
            return $this->redirectToDashboard();
        }

        return view('auth/register', [
            'title' => 'Registrasi Akun - Portal Artikel Kampus',
        ]);
    }

    public function attemptRegister(): RedirectResponse
    {
        $rules = [
            'name'             => 'required|min_length[3]|max_length[100]',
            'email'            => 'required|valid_email|max_length[120]|is_unique[users.email]',
            'password'         => 'required|min_length[6]|max_length[100]',
            'password_confirm' => 'required|matches[password]',
        ];

        $messages = [
            'name' => [
                'required'   => 'Nama lengkap wajib diisi.',
                'min_length' => 'Nama lengkap minimal 3 karakter.',
            ],
            'email' => [
                'required'    => 'Email wajib diisi.',
                'valid_email' => 'Format email tidak valid.',
                'is_unique'   => 'Email ini sudah terdaftar. Silakan gunakan email lain.',
            ],
            'password' => [
                'required'   => 'Password wajib diisi.',
                'min_length' => 'Password minimal 6 karakter.',
            ],
            'password_confirm' => [
                'required' => 'Konfirmasi password wajib diisi.',
                'matches'  => 'Konfirmasi password tidak cocok dengan password.',
            ],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();
        $userModel->skipValidation(true)->insert([
            'name'     => trim((string) $this->request->getPost('name')),
            'email'    => strtolower(trim((string) $this->request->getPost('email'))),
            'password' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'     => 'user',
            'avatar'   => null,
        ]);

        return redirect()->to('/login')
            ->with('success', 'Registrasi berhasil! Silakan login menggunakan akun baru Anda.');
    }

    public function logout(): RedirectResponse
    {
        session()->destroy();

        return redirect()->to('/login')
            ->with('success', 'Anda telah berhasil keluar dari sesi.');
    }

    private function redirectToDashboard(): RedirectResponse
    {
        $target = session()->get('role') === 'admin' ? '/admin/dashboard' : '/user/dashboard';

        return redirect()->to($target);
    }
}
