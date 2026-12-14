<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ReservationModel;

class ReservationController extends BaseController
{
    public function index(): string
    {
        $model   = new ReservationModel();
        $filters = [
            'status_booking' => $this->request->getGet('status'),
            'area_tempat'    => $this->request->getGet('area'),
            'tanggal'        => $this->request->getGet('tanggal'),
            'keyword'        => $this->request->getGet('q'),
        ];

        return view('admin/reservations/index', [
            'title'        => 'Kelola Booking Tempat - ManganRek (FOODORDER)',
            'reservations' => $model->getFiltered($filters),
            'filters'      => $filters,
        ]);
    }

    public function updateStatus(int $id)
    {
        $model = new ReservationModel();
        $row   = $model->find($id);

        if (! $row) {
            return redirect()->to('/admin/reservations')->with('error', 'Data booking tidak ditemukan.');
        }

        $rules = [
            'status_booking' => 'required|in_list[menunggu,dikonfirmasi,selesai,dibatalkan]',
            'status_dp'      => 'permit_empty|in_list[belum_bayar,lunas]',
            'nomor_meja'     => 'permit_empty|max_length[25]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->with('error', 'Input status, DP, atau nomor meja tidak valid.');
        }

        $statusDp = (string) $this->request->getPost('status_dp');

        $model->update($id, [
            'status_booking' => (string) $this->request->getPost('status_booking'),
            'status_dp'      => $statusDp !== '' ? $statusDp : ($row['status_dp'] ?? 'belum_bayar'),
            'nomor_meja'     => trim((string) $this->request->getPost('nomor_meja')) ?: null,
            'handled_by'     => (int) session()->get('user_id'),
        ]);

        return redirect()->to('/admin/reservations')
            ->with('success', 'Booking ' . $row['kode_booking'] . ' berhasil diperbarui.');
    }
}
