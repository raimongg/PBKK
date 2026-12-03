<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    public function login()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to(session()->get('role') === 'admin' ? '/admin/dashboard' : '/member/dashboard');
        }

        return view('auth/login', [
            'title' => 'Login - E-Library Digital',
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
        $user      = $userModel->findByEmail($email);

        if (! $user || ! password_verify($password, $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Email atau password tidak sesuai.');
        }

        session()->set([
            'isLoggedIn'  => true,
            'user_id'     => (int) $user['id'],
            'name'        => $user['name'],
            'email'       => $user['email'],
            'role'        => $user['role'],
            'member_code' => $user['member_code'],
            'photo'       => $user['photo'],
        ]);

        $redirectTo = $user['role'] === 'admin' ? '/admin/dashboard' : '/member/dashboard';

        return redirect()->to($redirectTo)->with('success', 'Selamat datang kembali, ' . $user['name'] . '!');
    }

    public function register()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to(session()->get('role') === 'admin' ? '/admin/dashboard' : '/member/dashboard');
        }

        return view('auth/register', [
            'title' => 'Daftar Anggota - E-Library Digital',
        ]);
    }

    public function attemptRegister()
    {
        $rules = [
            'name'             => 'required|min_length[3]|max_length[100]',
            'email'            => 'required|valid_email|max_length[120]|is_unique[users.email]',
            'phone'            => 'permit_empty|max_length[25]',
            'password'         => 'required|min_length[6]|max_length[100]',
            'password_confirm' => 'required|matches[password]',
        ];

        $messages = [
            'email' => [
                'is_unique' => 'Email tersebut sudah terdaftar.',
            ],
            'password_confirm' => [
                'matches' => 'Konfirmasi password tidak cocok.',
            ],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userModel  = new UserModel();
        $memberCode = $userModel->generateMemberCode();

        $userModel->insert([
            'name'        => trim((string) $this->request->getPost('name')),
            'email'       => trim((string) $this->request->getPost('email')),
            'password'    => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'        => 'member',
            'member_code' => $memberCode,
            'phone'       => trim((string) $this->request->getPost('phone')) ?: null,
            'photo'       => 'avatar-member1.png',
        ]);

        return redirect()->to('/login')->with('success', 'Registrasi berhasil! Kode anggota Anda: ' . $memberCode . '. Silakan login.');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/login')->with('success', 'Anda telah berhasil keluar dari sistem.');
    }
}
