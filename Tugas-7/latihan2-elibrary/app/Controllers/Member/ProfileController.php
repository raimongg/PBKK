<?php

namespace App\Controllers\Member;

use App\Controllers\BaseController;
use App\Models\UserModel;

class ProfileController extends BaseController
{
    protected UserModel $userModel;
    private array $protectedPhotos = ['avatar-admin.png', 'avatar-member1.png', 'avatar-member2.png'];

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index()
    {
        $userId = (int) session()->get('user_id');
        $member = $this->userModel->find($userId);

        return view('member/profile', [
            'title'  => 'Profil Anggota - E-Library',
            'member' => $member,
        ]);
    }

    public function update()
    {
        $userId = (int) session()->get('user_id');
        $member = $this->userModel->find($userId);

        if (! $member) {
            return redirect()->to('/logout');
        }

        $rules = [
            'name'     => 'required|min_length[3]|max_length[100]',
            'email'    => "required|valid_email|max_length[120]|is_unique[users.email,id,{$userId}]",
            'phone'    => 'permit_empty|max_length[25]',
            'password' => 'permit_empty|min_length[6]|max_length[100]',
        ];

        $photoFile = $this->request->getFile('photo');
        if ($photoFile && $photoFile->getError() !== UPLOAD_ERR_NO_FILE) {
            $rules['photo'] = 'is_image[photo]|max_size[photo,2048]|mime_in[photo,image/jpg,image/jpeg,image/png,image/webp]';
        }

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $photoName = $member['photo'];
        if ($photoFile && $photoFile->isValid() && ! $photoFile->hasMoved()) {
            $uploadDir = FCPATH . 'uploads/members';
            if (! is_dir($uploadDir)) {
                mkdir($uploadDir, 0775, true);
            }
            $newPhotoName = $photoFile->getRandomName();
            $photoFile->move($uploadDir, $newPhotoName);

            if (! empty($member['photo']) && ! in_array($member['photo'], $this->protectedPhotos, true)) {
                $oldPath = $uploadDir . DIRECTORY_SEPARATOR . $member['photo'];
                if (is_file($oldPath)) {
                    @unlink($oldPath);
                }
            }
            $photoName = $newPhotoName;
        }

        $updateData = [
            'name'  => trim((string) $this->request->getPost('name')),
            'email' => trim((string) $this->request->getPost('email')),
            'phone' => trim((string) $this->request->getPost('phone')) ?: null,
            'photo' => $photoName,
        ];

        $newPassword = (string) $this->request->getPost('password');
        if ($newPassword !== '') {
            $updateData['password'] = password_hash($newPassword, PASSWORD_DEFAULT);
        }

        $this->userModel->update($userId, $updateData);

        session()->set([
            'name'  => $updateData['name'],
            'email' => $updateData['email'],
            'photo' => $updateData['photo'],
        ]);

        return redirect()->to('/member/profile')->with('success', 'Profil Anda berhasil diperbarui.');
    }
}
