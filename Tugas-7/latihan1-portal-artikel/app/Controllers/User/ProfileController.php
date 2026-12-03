<?php

namespace App\Controllers\User;

use App\Controllers\BaseController;
use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;

class ProfileController extends BaseController
{
    public function index(): string
    {
        $userId    = (int) session()->get('user_id');
        $userModel = new UserModel();
        $user      = $userModel->find($userId);

        return view('user/profile', [
            'title'      => 'Profil Saya',
            'activeMenu' => 'profile',
            'user'       => $user,
        ]);
    }

    public function update(): RedirectResponse
    {
        $userId    = (int) session()->get('user_id');
        $userModel = new UserModel();
        $user      = $userModel->find($userId);

        if (! $user) {
            return redirect()->to('/user/dashboard')
                ->with('error', 'Data akun tidak ditemukan.');
        }

        $rules = [
            'name'  => 'required|min_length[3]|max_length[100]',
            'email' => "required|valid_email|max_length[120]|is_unique[users.email,id,{$userId}]",
        ];

        $password = (string) $this->request->getPost('password');
        if ($password !== '') {
            $rules['password']         = 'min_length[6]|max_length[100]';
            $rules['password_confirm'] = 'matches[password]';
        }

        $file = $this->request->getFile('avatar');
        if ($file && $file->getError() !== UPLOAD_ERR_NO_FILE) {
            $rules['avatar'] = 'uploaded[avatar]|is_image[avatar]|max_size[avatar,2048]|mime_in[avatar,image/jpg,image/jpeg,image/png,image/webp]';
        }

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $avatarName = $user['avatar'];
        if ($file && $file->isValid() && ! $file->hasMoved()) {
            $uploadDir = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . 'avatars';
            if (! is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $newAvatar = $file->getRandomName();
            $file->move($uploadDir, $newAvatar);

            if (! empty($user['avatar'])) {
                $oldPath = $uploadDir . DIRECTORY_SEPARATOR . $user['avatar'];
                if (is_file($oldPath)) {
                    @unlink($oldPath);
                }
            }

            $avatarName = $newAvatar;
        }

        $updateData = [
            'name'   => trim((string) $this->request->getPost('name')),
            'email'  => strtolower(trim((string) $this->request->getPost('email'))),
            'avatar' => $avatarName,
        ];

        if ($password !== '') {
            $updateData['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $userModel->skipValidation(true)->update($userId, $updateData);

        session()->set([
            'name'   => $updateData['name'],
            'email'  => $updateData['email'],
            'avatar' => $updateData['avatar'],
        ]);

        return redirect()->to('/user/profile')
            ->with('success', 'Profil Anda berhasil diperbarui.');
    }
}
