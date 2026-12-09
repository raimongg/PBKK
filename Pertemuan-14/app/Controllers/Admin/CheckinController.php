<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\EticketModel;

class CheckinController extends BaseController
{
    public function index()
    {
        $eticketModel = new EticketModel();
        $code         = trim((string) $this->request->getGet('code'));
        $ticket       = $code !== '' ? $eticketModel->findByTicketCode($code) : null;

        return view('admin/checkin/index', [
            'title'          => 'Validasi & Check-In E-Ticket | Admin TIKETIN',
            'activeMenu'     => 'checkin',
            'searchCode'     => $code,
            'ticket'         => $ticket,
            'searched'       => $code !== '',
            'recentCheckins' => $eticketModel->getRecentCheckins(15),
        ]);
    }

    public function verify()
    {
        $code = strtoupper(trim((string) $this->request->getPost('ticket_code')));
        if ($code === '') {
            return redirect()->to('/admin/validasi')->with('error', 'Masukkan atau pindai kode E-Ticket terlebih dahulu.');
        }

        return redirect()->to('/admin/validasi?code=' . urlencode($code));
    }

    public function checkin()
    {
        $code         = strtoupper(trim((string) $this->request->getPost('ticket_code')));
        $eticketModel = new EticketModel();
        $ticket       = $eticketModel->findByTicketCode($code);

        if (! $ticket) {
            return redirect()->to('/admin/validasi?code=' . urlencode($code))
                ->with('error', 'E-Ticket tidak ditemukan dalam database.');
        }

        if ($ticket['status'] === 'used') {
            return redirect()->to('/admin/validasi?code=' . urlencode($code))
                ->with('error', 'PERINGATAN: E-Ticket ini SUDAH DIGUNAKAN sebelumnya pada ' . format_tanggal_id($ticket['checked_in_at'], true) . '!');
        }

        if ($ticket['status'] !== 'valid' || $ticket['order_status'] !== 'paid') {
            return redirect()->to('/admin/validasi?code=' . urlencode($code))
                ->with('error', 'E-Ticket tidak valid atau pesanan telah dibatalkan.');
        }

        $eticketModel->update($ticket['id'], [
            'status'        => 'used',
            'checked_in_at' => date('Y-m-d H:i:s'),
            'checked_in_by' => (int) session()->get('user_id'),
        ]);

        return redirect()->to('/admin/validasi?code=' . urlencode($code))
            ->with('success', "CHECK-IN BERHASIL! Pemegang tiket {$ticket['holder_name']} ({$ticket['ticket_type_name']}) dipersilakan masuk melalui {$ticket['gate_info']}.");
    }
}
