<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class UserController extends BaseController
{
    public function index()
    {
        $search = trim((string) $this->request->getGet('q'));
        $role   = (string) $this->request->getGet('role');

        $model = new UserModel();
        if ($search !== '') {
            $model->groupStart()
                ->like('name', $search)
                ->orLike('email', $search)
                ->groupEnd();
        }
        if (in_array($role, ['customer', 'admin', 'operator'], true)) {
            $model->where('role', $role);
        }

        $users = $model->orderBy('id', 'DESC')->paginate(15, 'users');

        return view('admin/users/index', [
            'title'   => 'Manajemen Pengguna',
            'users'   => $users,
            'pager'   => $model->pager,
            'filters' => [
                'q'    => $search,
                'role' => $role,
            ],
        ]);
    }

    public function toggle(int $id)
    {
        if ($id === (int) session()->get('user_id')) {
            return redirect()->to('/admin/users')->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }

        $model = new UserModel();
        $user  = $model->find($id);
        if ($user === null) {
            return redirect()->to('/admin/users')->with('error', 'Pengguna tidak ditemukan.');
        }

        $next = (int) $user['is_active'] === 1 ? 0 : 1;
        $model->update($id, ['is_active' => $next]);

        return redirect()->to('/admin/users')->with('success', 'Status pengguna "' . $user['name'] . '" berhasil diperbarui.');
    }
}
