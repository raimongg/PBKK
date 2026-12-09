<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class UserController extends BaseController
{
    public function index()
    {
        $db    = \Config\Database::connect();
        $users = $db->table('users u')
            ->select('u.*')
            ->select('(SELECT COUNT(o.id) FROM orders o WHERE o.user_id = u.id) AS total_orders', false)
            ->select('(SELECT COALESCE(SUM(o.total_amount), 0) FROM orders o WHERE o.user_id = u.id AND o.status = "paid") AS total_spent', false)
            ->orderBy('u.created_at', 'DESC')
            ->get()
            ->getResultArray();

        return view('admin/users/index', [
            'title'      => 'Kelola Pengguna & Peran | Admin TIKETIN',
            'activeMenu' => 'users',
            'users'      => $users,
        ]);
    }

    public function organizers()
    {
        $db         = \Config\Database::connect();
        $organizers = $db->table('users u')
            ->select('u.*')
            ->select('(SELECT COUNT(e.id) FROM events e WHERE e.organizer_id = u.id) AS total_events', false)
            ->where('u.role', 'organizer')
            ->orderBy('u.created_at', 'DESC')
            ->get()
            ->getResultArray();

        return view('admin/users/organizers', [
            'title'      => 'Verifikasi Event Organizer | Admin TIKETIN',
            'activeMenu' => 'organizers',
            'organizers' => $organizers,
        ]);
    }

    public function verifyOrganizer(int $id)
    {
        $status = (string) $this->request->getPost('organizer_status');
        if (! in_array($status, ['verified', 'pending', 'rejected'], true)) {
            return redirect()->back()->with('error', 'Status verifikasi tidak valid.');
        }

        $userModel = new UserModel();
        $user      = $userModel->where('id', $id)->where('role', 'organizer')->first();
        if (! $user) {
            return redirect()->back()->with('error', 'Akun Organizer tidak ditemukan.');
        }

        $userModel->update($id, ['organizer_status' => $status]);
        return redirect()->back()->with('success', "Status Organizer {$user['name']} diperbarui menjadi " . strtoupper($status) . '.');
    }

    public function toggleStatus(int $id)
    {
        if ($id === (int) session()->get('user_id')) {
            return redirect()->back()->with('error', 'Anda tidak dapat menonaktifkan akun sendiri.');
        }

        $userModel = new UserModel();
        $user      = $userModel->find($id);
        if (! $user) {
            return redirect()->back()->with('error', 'Pengguna tidak ditemukan.');
        }

        $newStatus = (int) $user['is_active'] === 1 ? 0 : 1;
        $userModel->update($id, ['is_active' => $newStatus]);

        return redirect()->back()->with('success', 'Status akun pengguna berhasil diperbarui.');
    }

    public function updateRole(int $id)
    {
        if ($id === (int) session()->get('user_id')) {
            return redirect()->back()->with('error', 'Anda tidak dapat mengubah peran akun sendiri.');
        }

        $role = (string) $this->request->getPost('role');
        if (! in_array($role, ['customer', 'organizer', 'admin', 'officer'], true)) {
            return redirect()->back()->with('error', 'Peran pengguna tidak valid.');
        }

        $updateData = ['role' => $role];
        if ($role === 'organizer') {
            $updateData['organizer_status'] = 'verified';
        }

        (new UserModel())->update($id, $updateData);
        return redirect()->back()->with('success', 'Peran pengguna berhasil diperbarui menjadi ' . strtoupper($role) . '.');
    }
}
