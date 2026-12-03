<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;

class UserController extends BaseController
{
    public function index(): string
    {
        $keyword   = trim((string) $this->request->getGet('q'));
        $userModel = new UserModel();
        $users     = $userModel->getUsersWithArticleCount($keyword);

        return view('admin/users/index', [
            'title'      => 'Kelola Pengguna',
            'activeMenu' => 'users',
            'users'      => $users,
            'keyword'    => $keyword,
        ]);
    }

    public function delete(int $id): RedirectResponse
    {
        if ($id === (int) session()->get('user_id')) {
            return redirect()->to('/admin/users')
                ->with('error', 'Anda tidak dapat menghapus akun Anda sendiri yang sedang aktif.');
        }

        $userModel = new UserModel();
        $user      = $userModel->find($id);

        if (! $user) {
            return redirect()->to('/admin/users')
                ->with('error', 'Data pengguna tidak ditemukan.');
        }

        if (! empty($user['avatar'])) {
            $avatarPath = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . 'avatars' . DIRECTORY_SEPARATOR . $user['avatar'];
            if (is_file($avatarPath)) {
                @unlink($avatarPath);
            }
        }

        $userModel->delete($id);

        return redirect()->to('/admin/users')
            ->with('success', 'Pengguna "' . $user['name'] . '" berhasil dihapus.');
    }
}
