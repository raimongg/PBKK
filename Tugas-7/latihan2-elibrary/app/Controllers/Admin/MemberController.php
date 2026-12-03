<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class MemberController extends BaseController
{
    protected UserModel $userModel;
    private array $protectedPhotos = ['avatar-admin.png', 'avatar-member1.png', 'avatar-member2.png'];

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index()
    {
        $keyword = trim((string) $this->request->getGet('q'));
        $members = $this->userModel->getMembers($keyword !== '' ? $keyword : null, 8);

        return view('admin/members/index', [
            'title'   => 'Kelola Anggota - E-Library',
            'members' => $members,
            'pager'   => $this->userModel->pager,
            'keyword' => $keyword,
        ]);
    }

    public function create()
    {
        return view('admin/members/create', [
            'title'         => 'Tambah Anggota - E-Library',
            'suggestedCode' => $this->userModel->generateMemberCode(),
        ]);
    }

    public function store()
    {
        $rules = [
            'name'        => 'required|min_length[3]|max_length[100]',
            'email'       => 'required|valid_email|max_length[120]|is_unique[users.email]',
            'member_code' => 'required|max_length[30]|is_unique[users.member_code]',
            'phone'       => 'permit_empty|max_length[25]',
            'password'    => 'required|min_length[6]|max_length[100]',
        ];

        $photoFile = $this->request->getFile('photo');
        if ($photoFile && $photoFile->getError() !== UPLOAD_ERR_NO_FILE) {
            $rules['photo'] = 'is_image[photo]|max_size[photo,2048]|mime_in[photo,image/jpg,image/jpeg,image/png,image/webp]';
        }

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $photoName = 'avatar-member1.png';
        if ($photoFile && $photoFile->isValid() && ! $photoFile->hasMoved()) {
            $uploadDir = FCPATH . 'uploads/members';
            if (! is_dir($uploadDir)) {
                mkdir($uploadDir, 0775, true);
            }
            $photoName = $photoFile->getRandomName();
            $photoFile->move($uploadDir, $photoName);
        }

        $this->userModel->insert([
            'name'        => trim((string) $this->request->getPost('name')),
            'email'       => trim((string) $this->request->getPost('email')),
            'password'    => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'        => 'member',
            'member_code' => strtoupper(trim((string) $this->request->getPost('member_code'))),
            'phone'       => trim((string) $this->request->getPost('phone')) ?: null,
            'photo'       => $photoName,
        ]);

        return redirect()->to('/admin/members')->with('success', 'Anggota baru berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $member = $this->userModel->where('role', 'member')->find($id);
        if (! $member) {
            return redirect()->to('/admin/members')->with('error', 'Data anggota tidak ditemukan.');
        }

        return view('admin/members/edit', [
            'title'  => 'Edit Anggota - E-Library',
            'member' => $member,
        ]);
    }

    public function update(int $id)
    {
        $member = $this->userModel->where('role', 'member')->find($id);
        if (! $member) {
            return redirect()->to('/admin/members')->with('error', 'Data anggota tidak ditemukan.');
        }

        $rules = [
            'name'        => 'required|min_length[3]|max_length[100]',
            'email'       => "required|valid_email|max_length[120]|is_unique[users.email,id,{$id}]",
            'member_code' => "required|max_length[30]|is_unique[users.member_code,id,{$id}]",
            'phone'       => 'permit_empty|max_length[25]',
            'password'    => 'permit_empty|min_length[6]|max_length[100]',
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
            'name'        => trim((string) $this->request->getPost('name')),
            'email'       => trim((string) $this->request->getPost('email')),
            'member_code' => strtoupper(trim((string) $this->request->getPost('member_code'))),
            'phone'       => trim((string) $this->request->getPost('phone')) ?: null,
            'photo'       => $photoName,
        ];

        $newPassword = (string) $this->request->getPost('password');
        if ($newPassword !== '') {
            $updateData['password'] = password_hash($newPassword, PASSWORD_DEFAULT);
        }

        $this->userModel->update($id, $updateData);

        return redirect()->to('/admin/members')->with('success', 'Data anggota berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $member = $this->userModel->where('role', 'member')->find($id);
        if (! $member) {
            return redirect()->to('/admin/members')->with('error', 'Data anggota tidak ditemukan.');
        }

        if (! empty($member['photo']) && ! in_array($member['photo'], $this->protectedPhotos, true)) {
            $oldPath = FCPATH . 'uploads/members/' . $member['photo'];
            if (is_file($oldPath)) {
                @unlink($oldPath);
            }
        }

        $this->userModel->delete($id);

        return redirect()->to('/admin/members')->with('success', 'Data anggota berhasil dihapus.');
    }
}
