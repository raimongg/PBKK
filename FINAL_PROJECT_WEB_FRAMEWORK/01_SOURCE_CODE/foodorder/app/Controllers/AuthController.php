<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    public function login(): string
    {
        return view('auth/login', [
            'title' => 'Masuk - ManganRek (FOODORDER)',
        ]);
    }

    public function attemptLogin()
    {
        $rules = [
            'email' => [
                'rules'  => 'required|valid_email',
                'errors' => [
                    'required'    => 'Email wajib diisi.',
                    'valid_email' => 'Format email tidak valid.',
                ],
            ],
            'password' => [
                'rules'  => 'required|min_length[6]',
                'errors' => [
                    'required'   => 'Password wajib diisi.',
                    'min_length' => 'Password minimal 6 karakter.',
                ],
            ],
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();
        $user      = $userModel->findByEmail((string) $this->request->getPost('email'));

        if (! $user || ! password_verify((string) $this->request->getPost('password'), $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Email atau password salah.');
        }

        if ((int) $user['is_active'] !== 1) {
            return redirect()->back()->withInput()->with('error', 'Akun Anda sedang dinonaktifkan. Hubungi administrator.');
        }

        session()->regenerate();
        session()->set([
            'isLoggedIn' => true,
            'user_id'    => (int) $user['id'],
            'user_nama'  => $user['nama'],
            'user_email' => $user['email'],
            'user_role'  => $user['role'],
        ]);

        if (in_array($user['role'], ['admin', 'kasir'], true)) {
            return redirect()->to('/admin/dashboard')
                ->with('success', 'Selamat datang kembali, ' . $user['nama'] . '!');
        }

        return redirect()->to('/')
            ->with('success', 'Login berhasil! Sugeng rawuh! Selamat memesan di ManganRek.');
    }

    public function register(): string
    {
        return view('auth/register', [
            'title' => 'Daftar Akun - ManganRek (FOODORDER)',
        ]);
    }

    public function attemptRegister()
    {
        $rules = [
            'nama' => [
                'rules'  => 'required|min_length[3]|max_length[100]',
                'errors' => [
                    'required'   => 'Nama lengkap wajib diisi.',
                    'min_length' => 'Nama minimal 3 karakter.',
                ],
            ],
            'email' => [
                'rules'  => 'required|valid_email|is_unique[users.email]',
                'errors' => [
                    'required'    => 'Email wajib diisi.',
                    'valid_email' => 'Format email tidak valid.',
                    'is_unique'   => 'Email ini sudah terdaftar.',
                ],
            ],
            'no_hp' => [
                'rules'  => 'required|min_length[9]|max_length[20]',
                'errors' => [
                    'required'   => 'Nomor HP wajib diisi.',
                    'min_length' => 'Nomor HP minimal 9 digit.',
                ],
            ],
            'password' => [
                'rules'  => 'required|min_length[6]',
                'errors' => [
                    'required'   => 'Password wajib diisi.',
                    'min_length' => 'Password minimal 6 karakter.',
                ],
            ],
            'password_confirm' => [
                'rules'  => 'required|matches[password]',
                'errors' => [
                    'required' => 'Konfirmasi password wajib diisi.',
                    'matches'  => 'Konfirmasi password tidak cocok.',
                ],
            ],
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();
        $userId    = $userModel->insert([
            'nama'      => trim((string) $this->request->getPost('nama')),
            'email'     => strtolower(trim((string) $this->request->getPost('email'))),
            'password'  => password_hash((string) $this->request->getPost('password'), PASSWORD_BCRYPT),
            'role'      => 'customer',
            'no_hp'     => trim((string) $this->request->getPost('no_hp')),
            'alamat'    => trim((string) $this->request->getPost('alamat')),
            'is_active' => 1,
        ]);

        session()->regenerate();
        session()->set([
            'isLoggedIn' => true,
            'user_id'    => (int) $userId,
            'user_nama'  => trim((string) $this->request->getPost('nama')),
            'user_email' => strtolower(trim((string) $this->request->getPost('email'))),
            'user_role'  => 'customer',
        ]);

        return redirect()->to('/')->with('success', 'Registrasi berhasil! Akun Anda telah aktif.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('success', 'Anda telah keluar dari sistem.');
    }

    public function profile(): string
    {
        $userModel = new UserModel();
        $user      = $userModel->find((int) session()->get('user_id'));

        return view('auth/profile', [
            'title' => 'Profil Saya - ManganRek (FOODORDER)',
            'user'  => $user,
        ]);
    }

    public function updateProfile()
    {
        $userId = (int) session()->get('user_id');

        $rules = [
            'nama' => [
                'rules'  => 'required|min_length[3]|max_length[100]',
                'errors' => ['required' => 'Nama wajib diisi.'],
            ],
            'no_hp' => [
                'rules'  => 'permit_empty|min_length[9]|max_length[20]',
                'errors' => ['min_length' => 'Nomor HP minimal 9 karakter.'],
            ],
        ];

        $newPassword = (string) $this->request->getPost('password');
        if ($newPassword !== '') {
            $rules['password'] = [
                'rules'  => 'min_length[6]',
                'errors' => ['min_length' => 'Password baru minimal 6 karakter.'],
            ];
            $rules['password_confirm'] = [
                'rules'  => 'matches[password]',
                'errors' => ['matches' => 'Konfirmasi password baru tidak cocok.'],
            ];
        }

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'nama'   => trim((string) $this->request->getPost('nama')),
            'no_hp'  => trim((string) $this->request->getPost('no_hp')),
            'alamat' => trim((string) $this->request->getPost('alamat')),
        ];

        if ($newPassword !== '') {
            $data['password'] = password_hash($newPassword, PASSWORD_BCRYPT);
        }

        $userModel = new UserModel();
        $userModel->update($userId, $data);

        session()->set('user_nama', $data['nama']);

        return redirect()->to('/profile')->with('success', 'Profil berhasil diperbarui.');
    }
}
