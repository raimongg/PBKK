<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrderModel;
use App\Models\UserModel;

class UserController extends BaseController
{
    public function index(): string
    {
        $userModel = new UserModel();
        $role      = $this->request->getGet('role');
        $keyword   = $this->request->getGet('q');

        $builder = $userModel;
        if ($role && in_array($role, ['admin', 'kasir', 'customer'], true)) {
            $builder = $builder->where('role', $role);
        }
        if ($keyword && trim($keyword) !== '') {
            $kw = trim($keyword);
            $builder = $builder->groupStart()
                ->like('nama', $kw)
                ->orLike('email', $kw)
                ->orLike('no_hp', $kw)
                ->groupEnd();
        }

        return view('admin/users/index', [
            'title'      => 'Kelola Pengguna - ManganRek (FOODORDER)',
            'users'      => $builder->orderBy('id', 'DESC')->findAll(),
            'activeRole' => $role,
            'keyword'    => $keyword,
        ]);
    }

    public function create(): string
    {
        return view('admin/users/form', [
            'title'  => 'Tambah Pengguna - ManganRek (FOODORDER)',
            'user'   => null,
            'action' => site_url('admin/users/store'),
        ]);
    }

    public function store()
    {
        $rules = [
            'nama'     => 'required|min_length[3]|max_length[100]',
            'email'    => 'required|valid_email|is_unique[users.email]',
            'role'     => 'required|in_list[admin,kasir,customer]',
            'password' => 'required|min_length[6]',
            'no_hp'    => 'permit_empty|max_length[20]',
            'alamat'   => 'permit_empty|max_length[500]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();
        $userModel->insert([
            'nama'      => trim((string) $this->request->getPost('nama')),
            'email'     => strtolower(trim((string) $this->request->getPost('email'))),
            'password'  => password_hash((string) $this->request->getPost('password'), PASSWORD_BCRYPT),
            'role'      => (string) $this->request->getPost('role'),
            'no_hp'     => trim((string) $this->request->getPost('no_hp')) ?: null,
            'alamat'    => trim((string) $this->request->getPost('alamat')) ?: null,
            'is_active' => $this->request->getPost('is_active') ? 1 : 0,
        ]);

        return redirect()->to('/admin/users')->with('success', 'Pengguna baru berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $userModel = new UserModel();
        $user      = $userModel->find($id);

        if (! $user) {
            return redirect()->to('/admin/users')->with('error', 'Pengguna tidak ditemukan.');
        }

        return view('admin/users/form', [
            'title'  => 'Edit Pengguna - ManganRek (FOODORDER)',
            'user'   => $user,
            'action' => site_url('admin/users/update/' . $id),
        ]);
    }

    public function update(int $id)
    {
        $userModel = new UserModel();
        $user      = $userModel->find($id);

        if (! $user) {
            return redirect()->to('/admin/users')->with('error', 'Pengguna tidak ditemukan.');
        }

        $rules = [
            'nama'   => 'required|min_length[3]|max_length[100]',
            'email'  => "required|valid_email|is_unique[users.email,id,{$id}]",
            'role'   => 'required|in_list[admin,kasir,customer]',
            'no_hp'  => 'permit_empty|max_length[20]',
            'alamat' => 'permit_empty|max_length[500]',
        ];

        $newPassword = (string) $this->request->getPost('password');
        if ($newPassword !== '') {
            $rules['password'] = 'min_length[6]';
        }

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'nama'      => trim((string) $this->request->getPost('nama')),
            'email'     => strtolower(trim((string) $this->request->getPost('email'))),
            'role'      => (string) $this->request->getPost('role'),
            'no_hp'     => trim((string) $this->request->getPost('no_hp')) ?: null,
            'alamat'    => trim((string) $this->request->getPost('alamat')) ?: null,
            'is_active' => $this->request->getPost('is_active') ? 1 : 0,
        ];

        // Jangan biarkan admin menonaktifkan dirinya sendiri
        if ($id === (int) session()->get('user_id')) {
            $data['is_active'] = 1;
            $data['role']      = 'admin';
        }

        if ($newPassword !== '') {
            $data['password'] = password_hash($newPassword, PASSWORD_BCRYPT);
        }

        $userModel->update($id, $data);

        return redirect()->to('/admin/users')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        if ($id === (int) session()->get('user_id')) {
            return redirect()->to('/admin/users')->with('error', 'Anda tidak dapat menghapus akun yang sedang digunakan.');
        }

        $userModel = new UserModel();
        $user      = $userModel->find($id);
        if (! $user) {
            return redirect()->to('/admin/users')->with('error', 'Pengguna tidak ditemukan.');
        }

        $orderModel = new OrderModel();
        $orderCount = $orderModel->where('user_id', $id)->countAllResults();
        if ($orderCount > 0) {
            return redirect()->to('/admin/users')
                ->with('error', 'Pengguna "' . $user['nama'] . '" memiliki riwayat transaksi sehingga tidak dapat dihapus. Nonaktifkan akunnya melalui menu Edit.');
        }

        $userModel->delete($id);
        return redirect()->to('/admin/users')->with('success', 'Pengguna berhasil dihapus.');
    }
}
